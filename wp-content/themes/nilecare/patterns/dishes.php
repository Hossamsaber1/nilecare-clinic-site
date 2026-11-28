<?php
/**
 * Title: Doctors
 * Slug: nilecare/dishes
 * Categories: nilecare-sections
 * Description: Three doctor profile cards.
 *
 * @package NileCare
 */
?>
<!-- wp:group {"className":"nc-section","layout":{"type":"constrained"}} -->
<section class="wp-block-group nc-section" id="doctors">
	<div class="nc-wrap">
		<div class="nc-section__head nc-section__head--center">
			<span class="nc-eyebrow">فريق الأطباء</span>
			<h2 class="nc-section-title">نخبة من الأساتذة والاستشاريين</h2>
			<p class="nc-section-lead">كل أطبائنا أعضاء هيئات تدريس أو استشاريون بخبرة تزيد عن 10 سنوات في تخصصاتهم.</p>
		</div>
		<div class="nc-doctors__grid">
			<article class="nc-doctor">
				<div class="nc-doctor__media">
					<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/nc-doc1.jpg" alt="د. منى الشريف - استشارية الباطنة" loading="lazy" />
				</div>
				<div class="nc-doctor__body">
					<h3>د. منى الشريف</h3>
					<span class="nc-doctor__spec">استشارية الباطنة والقلب</span>
					<span class="nc-doctor__meta">دكتوراه الباطنة - القصر العيني | 18 سنة خبرة</span>
					<span class="nc-doctor__stars">★★★★★ 4.9</span>
					<a class="nc-btn" href="#book">احجز مع الدكتورة</a>
				</div>
			</article>
			<article class="nc-doctor">
				<div class="nc-doctor__media">
					<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/nc-doc2.jpg" alt="د. حسن عبد الله - أستاذ العظام" loading="lazy" />
				</div>
				<div class="nc-doctor__body">
					<h3>د. حسن عبد الله</h3>
					<span class="nc-doctor__spec">أستاذ العظام والمفاصل</span>
					<span class="nc-doctor__meta">أستاذ بكلية الطب - جامعة القاهرة | 25 سنة خبرة</span>
					<span class="nc-doctor__stars">★★★★★ 4.8</span>
					<a class="nc-btn" href="#book">احجز مع الدكتور</a>
				</div>
			</article>
			<article class="nc-doctor">
				<div class="nc-doctor__media">
					<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/nc-doc3.jpg" alt="د. كريم فتحي - أخصائي الأسنان" loading="lazy" />
				</div>
				<div class="nc-doctor__body">
					<h3>د. كريم فتحي</h3>
					<span class="nc-doctor__spec">أخصائي طب وتجميل الأسنان</span>
					<span class="nc-doctor__meta">ماجستير التركيبات الثابتة | 10 سنوات خبرة</span>
					<span class="nc-doctor__stars">★★★★★ 4.9</span>
					<a class="nc-btn" href="#book">احجز مع الدكتور</a>
				</div>
			</article>
		</div>
	</div>
</section>
<!-- /wp:group -->
