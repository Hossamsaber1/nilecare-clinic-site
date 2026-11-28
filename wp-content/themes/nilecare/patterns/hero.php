<?php
/**
 * Title: Hero
 * Slug: nilecare/hero
 * Categories: nilecare-sections
 * Description: Two-column hero with doctor photo, trust card and key numbers.
 *
 * @package NileCare
 */
?>
<!-- wp:group {"className":"nc-hero","layout":{"type":"constrained","contentSize":"100%"}} -->
<section class="wp-block-group nc-hero" id="top">
	<div class="nc-wrap">
		<div class="nc-hero__grid">
			<div>
				<span class="nc-hero__badge nc-anim">حجز أونلاين - من غير انتظار ولا طوابير</span>
				<h1 class="nc-anim nc-anim--d1">صحتك تستاهل <em>رعاية مختلفة</em></h1>
				<p class="nc-hero__lead nc-anim nc-anim--d2">نخبة من أساتذة واستشاريين في 6 تخصصات تحت سقف واحد، أحدث أجهزة التشخيص، ومواعيد محترمة بتبدأ في معادها. احجز كشفك في دقيقة.</p>
				<div class="nc-hero__actions nc-anim nc-anim--d3">
					<a class="nc-btn nc-btn--accent" href="#book">احجز كشفك دلوقتي</a>
					<a class="nc-btn nc-btn--ghost" href="#specialties">شوف التخصصات</a>
				</div>
				<div class="nc-hero__trust nc-anim nc-anim--d3">
					<div><strong>+15</strong>سنة خبرة</div>
					<div><strong>+40</strong>طبيب واستشاري</div>
					<div><strong>+20 ألف</strong>مريض بيثقوا بينا</div>
				</div>
			</div>
			<div class="nc-hero__media nc-anim nc-anim--d2">
				<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/nc-hero.jpg" alt="فريق مركز النيل الطبي" loading="eager" />
				<div class="nc-hero__card">
					<span class="nc-hero__card-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7.5-4.7-10-9.3C.4 8.6 2.3 5 5.7 5c2 0 3.4 1.1 4.3 2.4h4c.9-1.3 2.3-2.4 4.3-2.4 3.4 0 5.3 3.6 3.7 6.7C19.5 16.3 12 21 12 21z" transform="scale(0.92) translate(1,0)"/><path d="M3 12h4l2-3 3 6 2-3h7" fill="none" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
					<div>
						<strong>كشف طوارئ 24/7</strong>
						<span>فريق جاهز طول اليوم</span>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- /wp:group -->
