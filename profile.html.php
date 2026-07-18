<?php if (!defined('HTMLY')) die('HTMLy'); ?>

<?php if (!empty($breadcrumb)): ?>
<nav class="breadcrumb" aria-label="Breadcrumb"><?php echo $breadcrumb; ?></nav>
<?php endif; ?>

<header class="left-section-header profile-header" itemprop="accountablePerson" itemscope="itemscope" itemtype="https://schema.org/Person">
	<p class="left-eyebrow">Author</p>
	<h1 itemprop="name"><?php echo $author->name; ?></h1>
	<?php if (!empty($author->about)): ?><div class="profile-bio left-lead" itemprop="description"><?php echo $author->about; ?></div><?php endif; ?>
</header>

<section aria-label="<?php echo i18n('Post_by_author'); ?>">
	<h2 class="section-title"><?php echo i18n('Post_by_author'); ?></h2>
	<?php if (!empty($posts)): ?>
		<?php foreach ($posts as $p): ?>
		<article class="left-post left-post-compact">
			<p class="left-meta"><time><?php echo format_date($p->date); ?></time></p>
			<h2><a href="<?php echo $p->url; ?>"><?php echo $p->title; ?></a></h2>
		</article>
		<?php endforeach; ?>
	<?php else: ?>
	<div class="left-notice">No published posts were found for this author.</div>
	<?php endif; ?>
</section>
