<?php
/**
 * Title: Booking band
 * Slug: nilecare/reservation
 * Categories: nilecare-sections
 * Description: Appointment booking band with form (Contact Form 7 when seeded, static fallback otherwise).
 *
 * @package NileCare
 */

$nc_form_id = (int) get_option( 'nilecare_reservation_form' );
?>
<!-- wp:group {"className":"nc-section","layout":{"type":"constrained"}} -->
<section class="wp-block-group nc-section" id="book">
	<div class="nc-wrap">
		<div class="nc-book">
			<div>
				<span class="nc-eyebrow" style="color:#FFD9CE;">الحجز</span>
				<h2>احجز كشفك في أقل من دقيقة</h2>
				<p>املأ البيانات وهنتصل بيك نأكد المعاد، أو كلمنا على الخط الساخن. الحجز أونلاين متاح لكل التخصصات، والكشف الأول فيه خصم 20%.</p>
				<div class="nc-book__phones">
					<a href="tel:+201110000000" dir="ltr">0111 000 0000</a>
					<a href="tel:+20233300000" dir="ltr">02 3330 0000</a>
				</div>
			</div>
			<div class="nc-book__card">
				<h3>بيانات الحجز</h3>
				<?php
				if ( $nc_form_id ) {
					echo do_shortcode( sprintf( '[contact-form-7 id="%d" title="حجز موعد"]', $nc_form_id ) );
				} else {
					?>
				<form class="nc-form" action="#" method="post">
					<div class="nc-form__row">
						<input type="text" name="name" placeholder="الاسم بالكامل" required />
						<input type="tel" name="phone" placeholder="رقم الموبايل" required />
					</div>
					<div class="nc-form__row">
						<select name="specialty" required>
							<option value="" disabled selected>التخصص</option>
							<option>الباطنة والقلب</option>
							<option>الأسنان</option>
							<option>الأطفال وحديثي الولادة</option>
							<option>الجلدية والتجميل</option>
							<option>العظام والمفاصل</option>
						</select>
						<select name="doctor">
							<option value="" disabled selected>الدكتور (اختياري)</option>
							<option>د. منى الشريف</option>
							<option>د. حسن عبد الله</option>
							<option>د. كريم فتحي</option>
							<option>أقرب دكتور متاح</option>
						</select>
					</div>
					<div class="nc-form__row">
						<input type="date" name="date" required />
						<input type="time" name="time" required />
					</div>
					<textarea name="notes" rows="2" placeholder="عندك تأمين؟ اكتب اسم الشركة هنا"></textarea>
					<button type="submit" class="nc-btn nc-btn--accent">أكد الحجز</button>
				</form>
					<?php
				}
				?>
			</div>
		</div>
	</div>
</section>
<!-- /wp:group -->
