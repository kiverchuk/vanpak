<?php
require_once($_SERVER['DOCUMENT_ROOT'] . "/config.php");

if (!empty($_GET['news'])) {
    if (substr($_GET['news'], -1) == "/") {
        $_GET['news'] = substr($_GET['news'], 0, -1);
    }

    if (!$news = $db->getRow("SELECT * FROM news WHERE news_slug = ?s", $_GET['news'])) {
        header("location: /404/");
        die();
    }
    $title = $news['news_meta_title'];
    $meta_keywords = $news['news_meta_keywords'];
    $meta_desription = $news['news_meta_description'];

    $adjacent_news = $db->getAll(
        "SELECT news.*, IF(news_id >= ?i, news_id - ?i, ?i - news_id) AS diff FROM news WHERE news_id <> ?i ORDER BY diff LIMIT 9",
        $news['news_id'],
        $news['news_id'],
        $news['news_id'],
        $news['news_id']
    );
} else {
    $news_table = $db->getAll("SELECT * FROM news ORDER BY news_date DESC");
    $title = "Блог о эффективных и экологичных упаковочных решениях «VANPAK»";
    $meta_keywords = "блог VANPAK, упаковка, экологичная упаковка, снижение издержек, логистика, бумажный скотч, крафт-бумага, упаковочные решения, бизнес-статьи, устойчивая упаковка, Водоактивируемая лента и скотч сотовая крафт бумага";
    $meta_desription = "Блог VANPAK — полезные статьи об упаковке, логистике и экологичных решениях для бизнеса. Узнайте, как снизить издержки на упаковку, повысить эффективность и перейти на устойчивые материалы.";
}

function truncate($string, $length = 300, $append = "&hellip;")
{
    $string = trim($string);

    if (strlen($string) > $length) {
        $string = wordwrap($string, $length);
        $string = explode("\n", $string, 2);
        $string = $string[0] . $append;
    }

    return $string;
}

$months = array(
    1 => 'января',
    'февраля',
    'марта',
    'апреля',
    'мая',
    'июня',
    'июля',
    'августа',
    'сентября',
    'октября',
    'ноября',
    'декабря'
);

$alreadyInserted = false;
?>
<!DOCTYPE HTML>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
    <title><?php echo $title; ?></title>
    <meta name="description" content="<?php echo $meta_desription; ?>">
    <meta name="keywords" content="<?php echo $meta_keywords; ?>">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap');
    </style>
    <link href="../css/style.css" rel="stylesheet" type="text/css">
    <link href="../css/article.css" rel="stylesheet" type="text/css">
    <link href="/css/hero-section.css" rel="stylesheet" type="text/css">
    <link href="/css/blog.css" rel="stylesheet" type="text/css">
    <link href="/css/faq-section.css" rel="stylesheet" type="text/css">
    <?php include('../templates/new/favicon.php'); ?>
</head>

<body>
    <div class="mainwrap">
        <?php include "../templates/new/header.php"; ?>
        <div class="main-content">
            <?php if (isset($news_table)): ?>
                <div class="content-section bg-beige">
                    <nav class="breadcrumbs">
                        <ul>
                            <li><a href="/">Главная</a></li>
                        </ul>
                    </nav>
                    <!-- end .breadcrumbs-->

                    <h1 class="page-title">Блог о эффективной и экологичной упаковке</h1>

                    <ul class="blog-grid">
                        <?php foreach ($news_table as $newsItem): ?>
                            <li class="news-item">
                                <a class="blog-card" href="/blog/<?php echo $newsItem['news_slug']; ?>">
                                    <div class="image">
                                        <img class="to-scale"
                                            src="/img/news/<?php echo $newsItem['news_id'] . '-' . $newsItem['news_preview']; ?>"
                                            alt="<?php echo htmlspecialchars($newsItem['news_title']); ?>">
                                    </div>
                                    <div class="text">
                                        <div class="name"><?php echo $newsItem['news_title']; ?></div>
                                        <div class="descr">
                                            <?php echo truncate(strip_tags($newsItem['news_text']), 150); ?>
                                        </div>
                                    </div>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <!-- end .blog-grid-->

                    <div class="link-more">
                        <a class="btn btn-stroke-dark more-btn" href="#"><span>Больше новостей</span></a>
                    </div>
                    <!-- end .content-section-->
                <?php else: ?>
                    <div class="content-section article-section">
                        <nav class='breadcrumbs'>
                            <ul>
                                <li><a href="/">Главная</a></li>
                                <li><a href="/blog/">Блог</a></li>
                            </ul>
                        </nav>

                        <article class="article">
                            <h1><?php echo htmlspecialchars($news['news_title']); ?></h1>

                            <?php
                            $imageHtml = '
                            <figure class="article-image">
                                <span itemprop="image" itemscope itemtype="https://schema.org/ImageObject">
                                    <img 
                                        itemprop="url contentUrl"
                                        id="blah"
                                        src="/img/news/' . $news['news_id'] . '-' . $news['news_preview'] . '"
                                        alt="' . htmlspecialchars($news['news_title']) . '"
                                        title="' . htmlspecialchars($news['news_title']) . '"
                                    >
                                </span>
                            </figure>
                        ';

                            $text = $news['news_text'];
                            $firstClosingP = strpos($text, '</p>');

                            if ($firstClosingP !== false) {
                                $text = substr_replace($text, $imageHtml, $firstClosingP + 4, 0);
                            } else {
                                $text = $imageHtml . $text;
                            }

                            echo $text;
                            ?>

                            <script>
                                const images = document.querySelectorAll('img');
                                images.forEach(img => {
                                    if (img.id === 'blah' && !img.hasAttribute('itemprop')) {
                                        img.remove();
                                    }
                                });
                            </script>
                        </article>

                        <!-- end .article_sec -->
                    </div>
                    <!-- end .content-section-->

                    <div class="main-content">
                        <div class="content-section bg-beige hero-section">
                            <h2 class="h2 mob-center">Блог о эффективной и экологичной упаковке</h2>
                            <div class="wrap-slider blog-slider">
                                <div class="swiper">
                                    <div class="swiper-wrapper">
                                        <?php if (!empty($adjacent_news)): ?>
                                            <?php foreach ($adjacent_news as $news): ?>
                                                <div class="swiper-slide">
                                                    <a class="blog-card" href="/blog/<?php echo $news['news_slug']; ?>">
                                                        <div class="image">
                                                            <img class="to-scale"
                                                                src="/img/news/<?php echo $news['news_id'] . '-' . $news['news_preview']; ?>"
                                                                alt="<?php echo htmlspecialchars($news['news_title']); ?>">
                                                        </div>
                                                        <div class="text">
                                                            <div class="name"><?php echo $news['news_title']; ?></div>
                                                            <div class="descr">
                                                                <?php echo truncate(strip_tags($news['news_text']), 110); ?>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="btn btn-stroke-grey slider-arrow prev swiper-button-disabled">
                                    <svg width="20" height="20">
                                        <use xlink:href="/img/sprite.svg#chevron-left"></use>
                                    </svg>
                                </div>
                                <div class="btn btn-stroke-grey slider-arrow next">
                                    <svg width="20" height="20">
                                        <use xlink:href="/img/sprite.svg#chevron-right"></use>
                                    </svg>
                                </div>
                            </div>
                            <div class="link-more">
                                <a class="btn btn-stroke-dark" href="/blog/"><span>Узнать больше</span></a>
                            </div><br clear="all" /><br clear="all" />
                        </div>
                    </div>

                    <!-- end .main-content-->
                <?php endif; ?>

                </div>
                <?php include('../templates/new/footer.php'); ?>
                <!-- end .mainwrap-->
        </div>
        <script src='../js/jquery-3.7.1.min.js'></script>
        <script src='../js/jquery.inputmask.min.js'></script>
        <script src='../js/main.js'></script>

        <link href="../css/swiper-bundle.min.css" rel="stylesheet" type="text/css">
        <script src="../js/swiper-bundle.min.js"></script>
        <script src="../js/categories-slider.js"></script>
        <script src="../js/industries-slider.js"></script>
        <script src="../js/clients-logos.js"></script>
        <script src="../js/catalog-slider.js"></script>
        <script src="../js/blog-slider.js"></script>
        <script src="../js/faq-section.js"></script>
        <!-- Этот блок лучше вынести в отдельный файл -->
        <script>
            $(document).ready(function() {
                var $newsItems = $('.blog-grid li.news-item');
                $newsItems.hide();
                $newsItems.slice(0, 9).show();
                $('.more-btn').on('click', function(e) {
                    e.preventDefault();
                    $newsItems.slideDown();
                    $(this).fadeOut('slow');
                });
            });
        </script>
</body>

</html>