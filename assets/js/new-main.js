//slide comasano + video
if (screen.width < 575) {
    var cnt = $(".grandparent-receta").contents();
    $(".grandparent-receta").replaceWith(cnt);
    var cnt2 = $(".parent-receta").contents();
    $(".parent-receta").replaceWith(cnt2);

    var cntvideo = $(".grandparent-videos").contents();
    $(".grandparent-videos").replaceWith(cntvideo);
    var cntvideo2 = $(".parent-videos").contents();
    $(".parent-videos").replaceWith(cntvideo2);
}

$(document).ready(function(){

    //ver más/menos
    /*$('.verMasMenos').on('click', function() {
        $(this).toggleClass('open'); 
    });*/

    //collapse
    $('.btn-coll').on('click', function() {
        var targetElement = $(this).data('targetcoll'); 
        if( $(this).is('.open') ) {
            $('.btn-coll').removeClass('open');
            console.log('has open');
        } else {            
            $('.btn-coll').removeClass('open');
            $(this).addClass('open');     
        }
               
        abrirCollapse(targetElement);
        return false;
    });

    function abrirCollapse(targetElement) {
        if( $('#'+targetElement).is('.show') ) {
            $('.c-coll .contenido').removeClass('show');
        } else {
            $('.c-coll .contenido').removeClass('show');
            $('#'+targetElement).addClass('show');
        }
    }   

    //boton ingles/español
    $('.inglesEspanol').on('click', function() {
        var targetElement = $(this).data('targetidioma');
        var parentElement = $(this).parent().parent();
  
        if ( parentElement.is('.'+targetElement) ) {        
        } else {
          parentElement.removeClass('esp').removeClass('eng');
          parentElement.addClass(targetElement);
        }
    });

    //slide comesano
    $('.slide-recetas').slick({
        dots: true,
        infinite: false,
        customPaging : function(slider, i) {
            var thumb = $(slider.$slides[i]).data();
            return '<a>'+(i+1)+'</a>';
        },
        prevArrow: "<i class='icon i-arrow-left'></i>",
        nextArrow: "<i class='icon i-arrow-right'></i>", 
        slidesToShow: 1,
        rows: 0,        
    });
    $('.slide-videos').slick({
        slidesToShow: 1,
        dots: true,
        customPaging : function(slider, i) {
            var thumb = $(slider.$slides[i]).data();
            return '<a>'+(i+1)+'</a>';
        },
        prevArrow: "<img class='left-arrow-video' src='assets/img/comasano/play-video.png' alt=''>",
        nextArrow: "<img class='right-arrow-video' src='assets/img/comasano/play-video.png' alt=''>", 
    });  
    $('a[data-slide]').click(function(e) {
        e.preventDefault();
        var slideno = $(this).data('slide');
        $('.slide-videos').slick('slickGoTo', slideno - 1);
    });
     $('.slide-avisoimportante').slick({
        dots: true,
        infinite: false,
        prevArrow: false,
        nextArrow: false, 
        slidesToShow: 1,
        autoplay: true,
        autoplayspeed: 4000,
        
     });
});
