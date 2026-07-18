<?php if (!defined('HTMLY')) die('HTMLy'); ?>

<?php if (!empty($breadcrumb)): ?>
<nav class="breadcrumb" aria-label="Breadcrumb"><?php echo $breadcrumb; ?></nav>
<?php endif; ?>

<?php if (is_index()): ?>
<section class="left-hero">
	<h1><?php echo blog_tagline() ? blog_tagline() : blog_title(); ?></h1>
	<?php if (blog_description()): ?><p class="left-lead"><?php echo blog_description(); ?></p><?php endif; ?>
</section>
<?php elseif (!empty($category)): ?>
<header class="left-section-header">
	<p class="left-eyebrow"><?php echo i18n('Category'); ?></p>
	<h1><?php echo $category->title; ?></h1>
	<?php if (!empty($category->body)): ?><div class="archive-description"><?php echo $category->body; ?></div><?php endif; ?>
</header>
<?php elseif (!empty($tag)): ?>
<header class="left-section-header">
	<p class="left-eyebrow"><?php echo i18n('Tags'); ?></p>
	<h1><?php echo $tag->title; ?></h1>
	<?php if (!empty($tag->description)): ?><div class="archive-description"><?php echo $tag->description; ?></div><?php endif; ?>
</header>
<?php endif; ?>

<?php $teaserType = config('teaser.type'); $readMore = config('read.more'); ?>
<section class="post-list" aria-label="Posts">
<?php foreach ($posts as $p): ?>
<article class="left-post" itemprop="blogPost" itemscope="itemscope" itemtype="https://schema.org/BlogPosting">
	<header class="post-header">
		<p class="left-meta">
			<time itemprop="datePublished"><?php echo format_date($p->date); ?></time>
			<?php if (!empty($p->readTime)): ?><span aria-hidden="true">·</span><span><?php echo $p->readTime; ?> min read</span><?php endif; ?>
			<?php if (!empty($p->category)): ?><span aria-hidden="true">·</span><span itemprop="articleSection"><?php echo $p->category; ?></span><?php endif; ?>
			<?php if (authorized($p)): ?><span aria-hidden="true">·</span><a href="<?php echo $p->url; ?>/edit?destination=post">Edit</a><?php endif; ?>
		</p>
		<?php if (!empty($p->link)): ?>
		<h2 itemprop="name"><a href="<?php echo $p->link; ?>"><?php echo $p->title; ?> &rarr;</a></h2>
		<?php else: ?>
		<h2 itemprop="name"><a href="<?php echo $p->url; ?>"><?php echo $p->title; ?></a></h2>
		<?php endif; ?>
	</header>

	<?php if (!empty($p->image)): ?>
	<figure class="featured-media"><a href="<?php echo $p->url; ?>"><img src="<?php echo $p->image; ?>" alt="<?php echo safe_html(strip_tags($p->title)); ?>" loading="lazy"></a></figure>
	<?php endif; ?>

	<?php if (!empty($p->video)): ?>
	<div class="responsive-media"><iframe src="https://www.youtube.com/embed/<?php echo get_video_id($p->video); ?>" title="<?php echo safe_html(strip_tags($p->title)); ?>" loading="lazy" allowfullscreen></iframe></div>
	<?php endif; ?>

	<?php if (!empty($p->audio)): ?>
	<div class="responsive-media responsive-media-audio"><iframe src="https://w.soundcloud.com/player/?url=<?php echo $p->audio; ?>&amp;auto_play=false&amp;visual=true" title="<?php echo safe_html(strip_tags($p->title)); ?>" loading="lazy"></iframe></div>
	<?php endif; ?>

	<?php if (!empty($p->quote)): ?><blockquote class="featured-quote"><?php echo $p->quote; ?></blockquote><?php endif; ?>

	<div class="post-teaser" itemprop="articleBody">
		<?php echo get_thumbnail($p->body); ?>
		<?php echo get_teaser($p->body, $p->url); ?>
		<?php if ($teaserType === 'trimmed'): ?> <a class="read-more" href="<?php echo $p->url; ?>"><?php echo $readMore; ?></a><?php endif; ?>
	</div>

	<?php if (!empty($p->tag)): ?><div class="left-tags"><?php echo $p->tag; ?></div><?php endif; ?>
</article>
<?php endforeach; ?>
</section>

<?php if (!empty($pagination['prev']) || !empty($pagination['next'])): ?>
<nav class="left-pagination" aria-label="Pagination">
	<span><?php if (!empty($pagination['prev'])): ?><a rel="prev" href="?page=<?php echo $page - 1; ?>">&larr; <?php echo i18n('Newer'); ?></a><?php else: ?>&larr; <?php echo i18n('Newer'); ?><?php endif; ?></span>
	<strong><?php echo $pagination['pagenum']; ?></strong>
	<span><?php if (!empty($pagination['next'])): ?><a rel="next" href="?page=<?php echo $page + 1; ?>"><?php echo i18n('Older'); ?> &rarr;</a><?php else: ?><?php echo i18n('Older'); ?> &rarr;<?php endif; ?></span>
</nav>
<?php endif; ?>

<?php if (disqus_count()): ?><?php echo disqus_count(); ?><?php endif; ?>
