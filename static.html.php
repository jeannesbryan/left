<?php if (!defined('HTMLY')) die('HTMLy'); ?>

<?php if (!empty($breadcrumb)): ?>
<nav class="breadcrumb" aria-label="Breadcrumb"><?php echo $breadcrumb; ?></nav>
<?php endif; ?>

<?php if (login()) echo tab($p); ?>

<article class="left-article static-page" itemscope="itemscope" itemtype="https://schema.org/WebPage">
	<header class="left-article-header">
		<p class="left-eyebrow">Page</p>
		<h1 itemprop="name"><?php echo $p->title; ?></h1>
		<?php if (!empty($p->description)): ?><p class="left-lead"><?php echo $p->description; ?></p><?php endif; ?>
		<?php if (authorized($p)): ?><p class="left-meta"><a href="<?php echo $p->url; ?>/edit?destination=post">Edit</a></p><?php endif; ?>
	</header>
	<div class="post-body article-body" itemprop="mainContentOfPage">
		<?php echo $p->body; ?>
	</div>
</article>

<?php if (!empty($next) || !empty($prev)): ?>
<nav class="post-navigation left-panel" aria-label="Page navigation">
	<div><?php if (!empty($next)): ?><a rel="next" href="<?php echo $next['url']; ?>">&larr; <?php echo $next['title']; ?></a><?php endif; ?></div>
	<div><?php if (!empty($prev)): ?><a rel="prev" href="<?php echo $prev['url']; ?>"><?php echo $prev['title']; ?> &rarr;</a><?php endif; ?></div>
</nav>
<?php endif; ?>
