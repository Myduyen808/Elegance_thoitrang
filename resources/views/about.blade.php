@extends('layouts.app')
@section('content')
  <main class="pt-90">
    <div class="mb-4 pb-4"></div>
    <section class="contact-us container">
      <div class="mw-930">
        <h2 class="page-title">Về chúng tôi</h2>
      </div>

      <div class="about-us__content pb-5 mb-5">
        <p class="mb-5">
          <img loading="lazy" class="w-100 h-auto d-block" src="assets/images/about/about-1.jpg" width="1410"
            height="550" alt="" />
        </p>
        <div class="mw-930">
          <h3 class="mb-4">CÂU CHUYỆN CỦA CHÚNG TÔI</h3>
          <p class="fs-6 fw-medium mb-4">Dù là những ngày tươi đẹp hay giông bão, chúng tôi luôn tin vào vẻ đẹp của sự giản dị, thoải mái và phong cách riêng. Chúng tôi không ngừng đổi mới để mang đến cho bạn trải nghiệm mua sắm hiện đại, tinh tế và đầy cảm hứng.</p>
          <p class="mb-4">Những chiếc váy mềm mại, đường cắt tinh tế, chất liệu thân thiện – mỗi sản phẩm đều mang theo câu chuyện riêng, góp phần tôn vinh vẻ đẹp và cá tính của người phụ nữ hiện đại.</p>
          <div class="row mb-3">
            <div class="col-md-6">
              <h5 class="mb-3">Sứ Mệnh</h5>
              <p class="mb-3">Mang đến những thiết kế thời trang chất lượng, dễ ứng dụng, giúp phụ nữ tự tin là chính mình mỗi ngày.</p>
            </div>
            <div class="col-md-6">
              <h5 class="mb-3">Tầm Nhìn</h5>
              <p class="mb-3">Trở thành thương hiệu thời trang được yêu thích nhờ sự kết hợp giữa phong cách, chất lượng và sự đồng hành cùng khách hàng.</p>
            </div>
          </div>
        </div>
        <div class="mw-930 d-lg-flex align-items-lg-center">
          <div class="image-wrapper col-lg-6">
            <img class="h-auto" loading="lazy" src="assets/images/about/about-1.jpg" width="450" height="500" alt="">
          </div>
          <div class="content-wrapper col-lg-6 px-lg-4">
            <h5 class="mb-3">Về Chúng Tôi</h5>
            <p>Chúng tôi là đội ngũ những người đam mê thời trang và luôn đặt khách hàng làm trung tâm. Từ khâu thiết kế đến lựa chọn chất liệu, từng chi tiết đều được chăm chút kỹ lưỡng. Chúng tôi tin rằng thời trang không chỉ là mặc đẹp mà còn là cách thể hiện cá tính và lối sống riêng của mỗi người.</p>
          </div>
        </div>
      </div>
    </section>

    <!--Team Area start -->
<div style="display: flex; align-items: center; gap: 20px; max-width: 800px; margin: 0 auto;">

  <!-- Ảnh -->
  <div style="flex-shrink: 0;">
    <img src="{{ asset('assets/images/about/duyen.png') }}" alt="Mỹ Duyên"
         style="width: 300px; height: auto; border-radius: 16px;">
  </div>

  <!-- Thông tin -->
  <div>
    <h3 style="font-size: 24px; margin: 0 0 4px;">Mỹ Duyên</h3>
    <p style="font-style: italic; color: #666; margin: 0 0 10px;">Founder</p>

    <!-- Icon mạng xã hội -->
    <div style="font-size: 18px;">
      <a href="https://www.facebook.com/my.duyen.79248" target="_blank"
         style="margin-right: 10px; color: #000;"><i class="fab fa-facebook"></i></a>
      <a href="https://www.instagram.com/your_instagram" target="_blank"
         style="margin-right: 10px; color: #000;"><i class="fab fa-instagram"></i></a>
    </div>
  </div>

</div>

<!--Team Area end -->
  </main>
@endsection
