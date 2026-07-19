<?php if (!defined('HTMLY')) die('HTMLy'); ?>

<nav class="breadcrumb breadcrumb-post" aria-label="Breadcrumb">
	<a class="breadcrumb-home" href="<?php echo site_url(); ?>">Home</a>
	<?php if (!empty($p->category)): ?>
	<span class="breadcrumb-step">
		<span class="breadcrumb-separator" aria-hidden="true">&raquo;</span>
		<span class="breadcrumb-category"><?php echo $p->category; ?></span>
	</span>
	<?php endif; ?>
	<span class="breadcrumb-step breadcrumb-current-step">
		<span class="breadcrumb-separator" aria-hidden="true">&raquo;</span>
		<span class="breadcrumb-current" aria-current="page"><?php echo $p->title; ?></span>
	</span>
</nav>

<?php if (login()) echo tab($p); ?>

<article class="left-article" itemprop="blogPost" itemscope="itemscope" itemtype="https://schema.org/BlogPosting">
	<header class="left-article-header">
		<a class="left-back" href="<?php echo site_url(); ?>">&larr; Back to home</a>
		<?php if (!empty($p->link)): ?>
		<h1 itemprop="name"><a href="<?php echo $p->link; ?>"><?php echo $p->title; ?> &rarr;</a></h1>
		<?php else: ?>
		<h1 itemprop="name"><?php echo $p->title; ?></h1>
		<?php endif; ?>
		<p class="left-meta">
			<time itemprop="datePublished"><?php echo format_date($p->date); ?></time>
			<?php if (!empty($p->readTime)): ?><span aria-hidden="true">·</span><span><?php echo $p->readTime; ?> min read</span><?php endif; ?>
			<?php if (!empty($p->category)): ?><span aria-hidden="true">·</span><span itemprop="articleSection"><?php echo $p->category; ?></span><?php endif; ?>
			<?php if (!empty($p->authorName)): ?><span aria-hidden="true">·</span><span itemprop="author"><a href="<?php echo $p->authorUrl; ?>"><?php echo $p->authorName; ?></a></span><?php endif; ?>
			<?php if (authorized($p)): ?><span aria-hidden="true">·</span><a href="<?php echo $p->url; ?>/edit?destination=post">Edit</a><?php endif; ?>
		</p>
		<?php if (!empty($p->tag)): ?><div class="left-tags"><?php echo $p->tag; ?></div><?php endif; ?>
	</header>

	<?php if (!empty($p->image)): ?><figure class="featured-media featured-media-single"><img src="<?php echo $p->image; ?>" alt="<?php echo safe_html(strip_tags($p->title)); ?>"></figure><?php endif; ?>
	<?php if (!empty($p->video)): ?><div class="responsive-media"><iframe src="https://www.youtube.com/embed/<?php echo get_video_id($p->video); ?>" title="<?php echo safe_html(strip_tags($p->title)); ?>" loading="lazy" allowfullscreen></iframe></div><?php endif; ?>
	<?php if (!empty($p->audio)): ?><div class="responsive-media responsive-media-audio"><iframe src="https://w.soundcloud.com/player/?url=<?php echo $p->audio; ?>&amp;auto_play=false&amp;visual=true" title="<?php echo safe_html(strip_tags($p->title)); ?>" loading="lazy"></iframe></div><?php endif; ?>
	<?php if (!empty($p->quote)): ?><blockquote class="featured-quote"><?php echo $p->quote; ?></blockquote><?php endif; ?>

	<div class="post-body article-body" itemprop="articleBody">
		<?php echo $p->body; ?>
	</div>
</article>

<?php if (!empty($p->related)): ?>
<section class="related-posts left-panel">
	<h2><?php echo i18n('Related_posts'); ?></h2>
	<?php echo get_related($p->related); ?>
</section>
<?php endif; ?>

<nav class="post-navigation left-panel" aria-label="Post navigation">
	<div><?php if (!empty($next)): ?><a rel="next" href="<?php echo $next['url']; ?>">&larr; <?php echo $next['title']; ?></a><?php endif; ?></div>
	<div><?php if (!empty($prev)): ?><a rel="prev" href="<?php echo $prev['url']; ?>"><?php echo $prev['title']; ?> &rarr;</a><?php endif; ?></div>
</nav>

<?php if (facebook() || disqus()): ?>
<section id="comments" class="comments left-panel">
	<?php if (facebook()): ?><div class="fb-comments" data-href="<?php echo $p->url; ?>" data-numposts="<?php echo config('fb.num'); ?>" data-colorscheme="<?php echo config('fb.color'); ?>"></div><?php endif; ?>
	<?php if (disqus()): ?><div id="disqus_thread"></div><?php endif; ?>
</section>
<?php endif; ?>

<?php if (disqus()): ?><?php echo disqus($p->title, $p->url); ?><?php endif; ?>
