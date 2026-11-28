<?php
/**
 * Title: About + booking steps
 * Slug: nilecare/about
 * Categories: nilecare-sections
 * Description: Clinic story with interior photo, plus 3 booking steps.
 *
 * @package NileCare
 */
?>
<!-- wp:group {"className":"nc-section nc-section--tinted","layout":{"type":"constrained"}} -->
<section class="wp-block-group nc-section nc-section--tinted" id="about">
	<div class="nc-wrap">
		<div class="nc-about">
			<div class="nc-about__media">
				<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/nc-clinic.jpg" alt="استقبال مركز النيل الطبي" loading="lazy" />
			</div>
			<div>
				<span class="nc-eyebrow">ليه مركز النيل الطبي؟</span>
				<h2 class="nc-section-title">رعاية تحس إنها معمولة ليك انت</h2>
				<p class="nc-section-lead">من 2009 وقاعدتنا ثابتة: الكشف مش كشفين في الساعة. الدكتور بيسمعك، والتحاليل والأشعة بتخلص في نفس الزيارة، والمواعيد محترمة.</p>
				<ul class="nc-about__points">
					<li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm-1.2 14.2-4-4 1.4-1.4 2.6 2.6 5.6-5.6 1.4 1.4z"/></svg>أساتذة واستشاريون معتمدون</li>
					<li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm-1.2 14.2-4-4 1.4-1.4 2.6 2.6 5.6-5.6 1.4 1.4z"/></svg>تعقيم بمعايير وزارة الصحة</li>
					<li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm-1.2 14.2-4-4 1.4-1.4 2.6 2.6 5.6-5.6 1.4 1.4z"/></svg>متعاقدون مع أغلب شركات التأمين</li>
					<li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm-1.2 14.2-4-4 1.4-1.4 2.6 2.6 5.6-5.6 1.4 1.4z"/></svg>نتايج التحاليل على واتساب</li>
				</ul>
				<a class="nc-btn" href="#book">احجز أول كشف</a>
			</div>
		</div>

		<div class="nc-steps">
			<div class="nc-step">
				<span class="nc-step__num">1</span>
				<h3>احجز أونلاين أو بالتليفون</h3>
				<p>اختار التخصص والمعاد اللي يناسبك من الفورم تحت، أو كلمنا وهنحجزلك في دقيقة.</p>
			</div>
			<div class="nc-step">
				<span class="nc-step__num">2</span>
				<h3>اكشف في معادك بالظبط</h3>
				<p>بنبعتلك تأكيد وتذكير على واتساب، ومفيش انتظار - معادك محجوز باسمك.</p>
			</div>
			<div class="nc-step">
				<span class="nc-step__num">3</span>
				<h3>متابعة بعد الكشف</h3>
				<p>الروشتة والتحاليل بتوصلك إلكترونيًا، وفريقنا بيتابع معاك لحد ما تطمن.</p>
			</div>
		</div>
	</div>
</section>
<!-- /wp:group -->
