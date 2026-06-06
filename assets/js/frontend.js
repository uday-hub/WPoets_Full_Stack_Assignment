$(document).ready(function () {
  /* Desktop Content Slider */

  if ($(".content-slider").length) {
    $(".content-slider").slick({
      arrows: false,
      dots: true,
      infinite: false,
      speed: 500,
      adaptiveHeight: false,
    });
  }

  /* Desktop Image Slider */

  if ($(".image-slider").length) {
    $(".image-slider").slick({
      arrows: false,
      dots: false,
      infinite: false,
      fade: true,
      speed: 500,
      adaptiveHeight: false,
    });
  }

  /* Sync both sliders */

  $(".content-slider").on("afterChange", function (event, slick, currentSlide) {
    $(".image-slider").slick("slickGoTo", currentSlide);
  });

  /* Category Click */

  $(".category-item").click(function () {
    $(".category-item").removeClass("active");

    $(this).addClass("active");

    var category = $(this).data("id");

    $.ajax({
      url: "ajax/get-slides.php",

      type: "POST",

      data: {
        category_id: category,
      },

      success: function (response) {
        var slides = response;

        var contentHtml = "";

        var imageHtml = "";

        $.each(slides, function (index, slide) {
          contentHtml += `

                    <div class="slide-box">

                        <div class="badge-box">

                            ${slide.badge_text}

                        </div>

                        <h3>

                            ${slide.heading}

                        </h3>

                        <a
                            href="${slide.button_link}"
                            class="learn-btn"
                        >

                            ${slide.button_text}

                            <img
                                src="assets/arrow-right.svg"
                            >

                        </a>

                    </div>

                    `;

          imageHtml += `

                    <div>

                        <img
                            src="uploads/${slide.image}"
                            class="main-image"
                        >

                    </div>

                    `;
        });

        $(".content-slider").slick("unslick");

        $(".image-slider").slick("unslick");

        $(".content-slider").html(contentHtml);

        $(".image-slider").html(imageHtml);

        $(".content-slider").slick({
          arrows: false,

          dots: true,

          infinite: false,
        });

        $(".image-slider").slick({
          arrows: false,

          dots: false,

          infinite: false,

          fade: true,
        });

        $(".content-slider").on(
          "afterChange",

          function (event, slick, currentSlide) {
            $(".image-slider").slick(
              "slickGoTo",

              currentSlide,
            );
          },
        );
      },
    });
  });

  /* Mobile Accordion */

 $('.accordion-header-custom').click(function () {

     $('.category-item').removeClass('active');

    $(this).closest('.category-item').addClass('active');

    var body = $(this).next();
    var icon = $(this).find('.plus-icon');

    // If already open
    if (body.hasClass('open')) {

        body.removeClass('open').slideUp(300);

        icon.attr('src', 'assets/plus-01.svg');

    } else {

        // Close all accordions
        $('.accordion-body-custom')
            .removeClass('open')
            .slideUp(300);

        // Reset all icons
        $('.plus-icon').attr('src', 'assets/plus-01.svg');

        // Open current
        body.addClass('open').slideDown(300, function () {

            body.find('.mobile-slider').slick('setPosition');

        });

        // Change icon
        icon.attr('src', 'assets/minus-01.svg');

    }

});
$('.category-item:first').addClass('active');

  /* Mobile Slider */

  $(".mobile-slider").slick({
    arrows: false,

    dots: true,

    infinite: false,

    adaptiveHeight: false,
  });
});

/* Open first accordion */

$(".accordion-header-custom:first")
  .find(".plus-icon")
  .attr("src", "assets/minus-01.svg");

$(".accordion-body-custom:first").show();

$(".mobile-slider:first").slick("setPosition");
