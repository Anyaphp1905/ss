<script src="<?php echo $site_path; ?>js/jquery-3.7.1.min.js" defer></script>
<script src="<?php echo $site_path; ?>js/bootstrap.bundle.min.js" defer></script>
<script src="<?php echo $site_path; ?>js/wow.js" defer></script>   
<script src="<?php echo $site_path; ?>js/jquery.zoomslider.js" defer></script>     
<script src="<?php echo $site_path; ?>js/jquery.fancybox.js" defer></script>
<script src="<?php echo $site_path; ?>js/custom.js" defer></script>
<script>
 $('#lang-en').click(function(){
    
     $.ajax(
     {
        url: 'language.php',
        type: 'POST',
        data: {lang: 'en'},
        success: function (result) {
           window.location.reload();
        }
     });
});

$('#lang-en2').click(function(){
    
    $.ajax(
    {
       url: 'language.php',
       type: 'POST',
       data: {lang: 'en'},
       success: function (result) {
          window.location.reload();
       }
    });
});

$('#lang-th').click(function(){
    
    $.ajax(
    {
       url: 'language.php',
       type: 'POST',
       data: {lang: 'th'},
       success: function (result) {
          window.location.reload();
       }
    });
});

$('#lang-th2').click(function(){
    
    $.ajax(
    {
       url: 'language.php',
       type: 'POST',
       data: {lang: 'th'},
       success: function (result) {
          window.location.reload();
       }
    });
});


 
</script>