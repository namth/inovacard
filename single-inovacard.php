<?php 
$function_div = "";
# dữ liệu tuỳ chỉnh
$data_replace = array(
    '{noi_dung_1}'  => 'Trân trọng kính mời',
    '{noi_dung_2}'  => 'Tới dự bữa tiệc thân mật <br>mừng lễ thành hôn cùng gia đình chúng tôi',
    '{noi_dung_3}'  => 'Tiệc cưới sẽ được tổ chức vào lúc: ',
    '{loi_moi}'     => wpautop('Sự hiện diện của bạn là niềm vui của gia đình chúng tôi. Chúng tôi xin chân thành cảm ơn và kính mong bạn sẽ có mặt trong ngày trọng đại của chúng tôi.'),
    '{khach_moi}'   => 'Bạn Mai',
    '{chu_re}'      => 'Đăng Khoa',
    '{co_dau}'      => 'Hạnh Quyên',
    '{G}'           => 'K',
    '{B}'           => 'Q',
    '{ngay_duong_lich_dam_cuoi}' => '11/11/2022',
    '{ngay_am_lich_dam_cuoi}'    => 'ngày 23 tháng 9 năm Nhâm Dần',
    '{gio_dam_cuoi}' => '09 giờ 30',
    '{wedding_location}'        => 'Tư gia',
    '{dia_diem_dam_cuoi}'       => '885 Tam Trinh, Quận Hoàng Mai, Thành phố Hà Nội',
    '{google_maps_dam_cuoi}'    => '<a href="https://maps.google.com/?q=21.028511,105.804817" class="googlemaps" target="_blank">Xem vị trí</a>',
    '{ngay_duong_lich_an_co}'   => '11/11/2022',
    '{ngay_am_lich_an_co}'      => 'ngày 23 tháng 9 năm Nhâm Dần',
    '{gio_an_co}'   => '11 giờ 30',
    '{party_location}'          => 'Trung tâm tiệc cưới',
    '{dia_diem_an_co}'          => '885 Tam Trinh, Quận Hoàng Mai, Thành phố Hà Nội',
    '{google_maps_an_co}'       => '<a href="https://maps.google.com/?q=21.028511,105.804817" class="googlemaps" target="_blank">Xem vị trí</a>',
    '{function_button}'         => $function_div,
    '{wp_header}'   => $wp_head,
    '{wp_footer}'   => $wp_footer,
    '{2}'           => 'bạn',
    '{1}'           => 'chúng tôi',
    '{ten}'         => 'Mai',
    '{wedding_dayname}'     => 'Chủ nhật',
    '{wedding_day}'         => '11',
    '{wedding_month}'       => '11',
    '{wedding_year}'        => '2022',
    '{wedding_moon_day}'        => '23',
    '{wedding_moon_month}'      => '9',
    '{wedding_moon_year}'       => '2022',
    '{wedding_moon_year_text}'  => 'Nhâm Dần',
    '{party_dayname}'     => 'Chủ nhật',
    '{party_day}'         => '11',
    '{party_month}'       => '11',
    '{party_year}'        => '2022',
    '{party_moon_day}'        => '23',
    '{party_moon_month}'      => '9',
    '{party_moon_year}'       => '2022',
    '{party_moon_year_text}'  => 'Nhâm Dần',
    '{bo_co_dau}'   => 'Nguyễn Văn Cao',
    '{me_co_dau}'   => 'Phạm Thị Tuyết',
    '{bo_chu_re}'   => 'Đinh Văn Linh',
    '{me_chu_re}'   => 'Vũ Mai Tính',
    '{wedding_iso_date}' => date('Y-m-d', strtotime('+30 days')) . 'T11:00:00+07:00',
    '{wedding_photo_html}' => '<img src="https://design.am.io.vn/wp-content/uploads/lp-demo/spring-1.jpg" alt="Đăng Khoa &amp; Hạnh Quyên">',
    '{love_story_section}' => '<section class="lp-section dark"><div class="lp-inner lp-reveal"><p class="lp-kicker">Chuyện tình của chúng mình</p><h2 class="lp-heading">Câu Chuyện Tình Yêu</h2><div class="lp-divider"><svg class="lp-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/></svg></div><div class="lp-story-layout"><div class="lp-story-frame"><div class="lp-story-frame-inner"><img src="https://design.am.io.vn/wp-content/uploads/lp-demo/spring-2.jpg" alt="Câu chuyện tình yêu" loading="lazy"></div></div><div class="lp-story-text"><span class="lp-story-quote-mark">“</span>Từ một chiều thu tình cờ gặp nhau năm 2021, hai trái tim dần tìm thấy nhịp đập chung.<br><br>Sau những chặng đường đầy ắp tiếng cười và sẻ chia, chúng mình sẵn sàng bước sang chương mới mang tên Gia Đình.</div></div></div></section>',
    '{timeline_section}' => '<section class="lp-section ivory"><div class="lp-inner lp-reveal"><p class="lp-kicker">Lịch trình ngày vui</p><h2 class="lp-heading">Ngày Hôm Ấy</h2><div class="lp-divider"><svg class="lp-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3h4l-.3 5a2.7 2.7 0 0 1-3.4 0z"/><path d="M14 3h4l.3 5a2.7 2.7 0 0 1-3.4 0z"/><path d="M8 10.5V19M16 10.5V19M5.5 19h5M13.5 19h5"/></svg></div><ol class="lp-timeline-list">'
        . '<li class="lp-tl-step"><span class="lp-tl-ico"><svg class="lp-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 21V4h10v17M3 21h18M15 6l4 1.5V21"/><circle cx="12" cy="13" r=".8"/></svg></span><div class="lp-tl-body"><span class="lp-tl-time">10:30</span><div class="lp-tl-title">Đón khách &amp; chụp ảnh lưu niệm</div></div></li>'
        . '<li class="lp-tl-step"><span class="lp-tl-ico"><svg class="lp-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="14" r="5.2"/><circle cx="15" cy="14" r="5.2"/><path d="M7.5 6.5 9 4.2l1.5 2.3"/></svg></span><div class="lp-tl-body"><span class="lp-tl-time">11:15</span><div class="lp-tl-title">Nghi lễ thành hôn</div></div></li>'
        . '<li class="lp-tl-step"><span class="lp-tl-ico"><svg class="lp-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3h4l-.3 5a2.7 2.7 0 0 1-3.4 0z"/><path d="M14 3h4l.3 5a2.7 2.7 0 0 1-3.4 0z"/><path d="M8 10.5V19M16 10.5V19M5.5 19h5M13.5 19h5"/></svg></span><div class="lp-tl-body"><span class="lp-tl-time">12:00</span><div class="lp-tl-title">Nâng ly khai tiệc</div></div></li>'
        . '<li class="lp-tl-step"><span class="lp-tl-ico"><svg class="lp-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 21h16M5 21v-6h14v6M7 15v-4h10v4M9 11V8M12 11V7M15 11V8"/></svg></span><div class="lp-tl-body"><span class="lp-tl-time">13:00</span><div class="lp-tl-title">Cắt bánh, văn nghệ &amp; chụp ảnh</div></div></li>'
        . '<li class="lp-tl-step"><span class="lp-tl-ico"><svg class="lp-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/></svg></span><div class="lp-tl-body"><span class="lp-tl-time">14:00</span><div class="lp-tl-title">Cảm ơn &amp; tiễn khách</div></div></li>'
        . '</ol></div></section>',
    '{wedding_gallery_section}' => '<section class="lp-section ivory-alt"><div class="lp-corners"><img class="lp-corner tl" src="https://design.am.io.vn/wp-content/uploads/2024/12/11-.png" alt=""><img class="lp-corner tr" src="https://design.am.io.vn/wp-content/uploads/2024/12/12-.png" alt=""><img class="lp-corner bl" src="https://design.am.io.vn/wp-content/uploads/2024/12/13-.png" alt=""><img class="lp-corner br" src="https://design.am.io.vn/wp-content/uploads/2024/12/14-.png" alt=""></div><div class="lp-inner lp-reveal"><p class="lp-kicker">Khoảnh khắc hạnh phúc</p><h2 class="lp-heading">Album Ảnh Cưới</h2><div class="lp-divider"><svg class="lp-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="M4 8h3l1.6-2h6.8L17 8h3v11H4z"/><circle cx="12" cy="13.2" r="3.4"/></svg></div><div class="lp-gallery-grid">'
        . '<div class="lp-gallery-item"><img src="https://design.am.io.vn/wp-content/uploads/lp-demo/spring-1.jpg" alt="Ảnh cưới 1" loading="lazy"></div>'
        . '<div class="lp-gallery-item"><img src="https://design.am.io.vn/wp-content/uploads/lp-demo/spring-2.jpg" alt="Ảnh cưới 2" loading="lazy"></div>'
        . '<div class="lp-gallery-item"><img src="https://design.am.io.vn/wp-content/uploads/lp-demo/spring-3.jpg" alt="Ảnh cưới 3" loading="lazy"></div>'
        . '<div class="lp-gallery-item"><img src="https://design.am.io.vn/wp-content/uploads/lp-demo/spring-4.jpg" alt="Ảnh cưới 4" loading="lazy"></div>'
        . '<div class="lp-gallery-item"><img src="https://design.am.io.vn/wp-content/uploads/lp-demo/spring-5.jpg" alt="Ảnh cưới 5" loading="lazy"></div>'
        . '</div></div></section>',
    '{wedding_gift_section}' => '<section class="lp-section ivory"><div class="lp-corners"><img class="lp-corner tl" src="https://design.am.io.vn/wp-content/uploads/2024/12/11-.png" alt=""><img class="lp-corner tr" src="https://design.am.io.vn/wp-content/uploads/2024/12/12-.png" alt=""><img class="lp-corner bl" src="https://design.am.io.vn/wp-content/uploads/2024/12/13-.png" alt=""><img class="lp-corner br" src="https://design.am.io.vn/wp-content/uploads/2024/12/14-.png" alt=""></div><div class="lp-inner lp-reveal"><p class="lp-kicker">Gửi trao yêu thương</p><h2 class="lp-heading">Hộp Mừng Cưới</h2><div class="lp-divider"><svg class="lp-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="M4 11h16v10H4zM3 7h18v4H3zM12 7v14"/><path d="M12 7c-1.5-3-5-3.5-5-1.2C7 7 9 7 12 7c3 0 5 0 5-1.2C17 3.5 13.5 4 12 7z"/></svg></div><div class="lp-gift-box"><div class="lp-gift-icon-wrap"><svg class="lp-ico lp-ico-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="M4 11h16v10H4zM3 7h18v4H3zM12 7v14"/><path d="M12 7c-1.5-3-5-3.5-5-1.2C7 7 9 7 12 7c3 0 5 0 5-1.2C17 3.5 13.5 4 12 7z"/></svg></div><p>Sự hiện diện của bạn là món quà quý giá nhất. Nếu muốn gửi thêm lời chúc phúc, bạn có thể dùng hộp mừng cưới bên dưới.</p><button type="button" class="lp-btn-burgundy" data-open-gift><svg class="lp-ico lp-ico-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 11h16v10H4zM3 7h18v4H3zM12 7v14"/></svg> Gửi mừng cưới</button></div></div></section><div class="lp-modal" id="lpGiftModal" aria-hidden="true"><div class="lp-modal-card"><button type="button" class="lp-modal-close" data-close-gift aria-label="Đóng">&times;</button><h4>Hộp Mừng Cưới</h4><p class="lp-modal-sub">Mừng cưới Nhà Trai (Mẫu xem thử)</p><div class="lp-gift-qr"><img src="https://img.vietqr.io/image/TPB-0000123456789-compact2.png?accountName=NGUYEN%20DANG%20KHOA" alt="QR Mừng cưới"></div><div class="lp-gift-meta"><div><strong>TPBank (TPB)</strong></div><div>STK: <strong>0000123456789</strong></div><div>Chủ TK: NGUYEN DANG KHOA</div></div><button type="button" class="lp-copy-btn" data-copy="0000123456789">Sao chép STK</button></div></div>',
    '{thank_you_section}' => '<div class="lp-thanks-photo"><img src="https://design.am.io.vn/wp-content/uploads/lp-demo/spring-5.jpg" alt="Cảm ơn"></div><h2 class="lp-thanks-title">Cảm ơn</h2><p class="lp-thanks-text">Cảm ơn bạn đã dành thời gian đọc tấm thiệp nhỏ này. Thật hạnh phúc nếu được đón bạn trong ngày vui của chúng mình.</p>',
);

if( have_posts() ) {
    while ( have_posts() ) {
        the_post();

        $html = get_field('html');
        #replace các component vào thiệp
        $html = component_replace($html);
        # nếu trong html có chứa các component con thì tiếp tục thay thế
        if (preg_match_all('/<#(.*?)#>/', $html, $matches)) {
            $html = component_replace($html);
        }
        
        $css_arr = explode('|', get_field('css'));
        foreach ($css_arr as $value) {
            if ($value) {
                $filelink = wp_get_attachment_url($value);
                $css .= '<link rel="stylesheet" href="' . $filelink . '" type="text/css" />';
            }
        }
        $data_replace['{html_header}'] = $css;

        $js_arr = explode('|', get_field('components'));
        foreach ($js_arr as $value) {
            if ($value) {
                $filelink = wp_get_attachment_url($value);
                $js .= '<script src="' . $filelink . '"></script>';
            }
        }
        $data_replace['{html_footer}'] = $js;

        $assets_arr = explode('|', get_field('assets'));
        foreach ($assets_arr as $value) {
            if ($value) {
                $filelink = wp_get_attachment_url($value);
                $filename = '{' . basename($filelink) . '}';
                $data_replace[$filename] = $filelink;
            }
        }

        $data_replace['{home_url}'] = get_bloginfo('url');

        # basic content
        $html   = replace_content($data_replace, $html);
    } 
}
print_r($html);

