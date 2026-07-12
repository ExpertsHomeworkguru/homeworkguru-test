
<?php 
$fArray = array(78,);
$fArray	=	array('3'=>'Chemistry Tutoring Help',
							'4'=>'Civil Engineering Tutoring Help',
							'7'=>'Electrical Engineering Tutoring Help','8'=>'Finance Tutoring Help','9'=>'Math Assignment Help','10'=>'Matlab Tutoring Help',
							'11'=>'Mechanical Engineering Tutoring Help','12'=>'Chemical Engineering Tutoring Help');?>

<div class="footer  bggry fs12">
<div class="container pt6">
<?php foreach($pageCategory as $pageCat => $pageVal){
	$pageAction = str_replace(" ","-",rtrim(strtolower($pageVal)));
	?>
<?php if(!empty($fPagesh[$pageCat])){ ?>
	<p class="fs14 fc_00 bo"> <?php echo $this->Html->link($pageVal, array('controller' => 'pages/'.$pageAction.'/', 'action' =>'' ));?></p>
	<ul class="w100p fl fs13 ftlink">
<?php		$i=0;
			foreach($fPagesh[$pageCat] as $page): ?>
		<?php if($i < 4){ ?>
			<li><?php echo $this->Html->link($page['Page']['name'], array('controller' => 'pages', 'action' => str_replace(" ","-",rtrim($page['Page']['name']))));?></li>
		<?php }else{ ?>
			<li class="overview-continued overview-continued<?php echo $pageCat; ?>"><?php echo $this->Html->link($page['Page']['name'], array('controller' => 'pages', 'action' => str_replace(" ","-",rtrim($page['Page']['name']))));?></li>
		<?php } $i++;
		endforeach; ?>

</ul>
<a id="show-overview<?php echo $pageCat; ?>" style="cursor:pointer" class="show_page" onclick=showPage(<?php echo $pageCat; ?>);  ><h4>More..</h4></a>
<a id="hide-overview<?php echo $pageCat; ?>" style="cursor:pointer" class="hide_page" onclick=hidePage(<?php echo $pageCat; ?>); ><h4>Less..</h4></a>
<?php	} ?>	
<div class="cb2"></div>
<?php } ?>


<div class="fl fc_00 b">
<?php if(!empty($fPages))foreach($fPages as $page):if($page['Page']['name'] !='career'){echo $this->Html->link($page['Page']['name'], array('controller' => 'pages', 'action' => urlencode(rtrim($page['Page']['name']))));}else{?>
<?php  echo $this->Html->link($page['Page']['name'], array('controller' => 'pages', 'action' => rtrim(str_replace(" ","-",$page['Page']['name']))));}?>
 | <?php endforeach; ?> <strong><a href="http://www.homeworkguru.com/blog/" target="_new" >Blog</a> | <?php echo $this->Html->link('Registration', array('controller' => 'pages', 'action' => 'registration'));?> | <?php echo $this->Html->link('Site Map', array('controller' => 'pages', 'action' => 'sitemap'));?> , All rights reserved.</strong>
<div class="cb2"></div>
</div>
<div class="cb"></div>
</div>


<div class="cb"></div>
</div>
</body>
</html>

<!--Start of Zopim Live Chat Script-->
<script type="text/javascript">
function showPage(pagCat){ 
		$(".overview-continued"+pagCat).show();
		$("#show-overview"+pagCat).hide();
		$("#hide-overview"+pagCat).show();
}
function hidePage(pagCat){
		$(".overview-continued"+pagCat).hide();
		$("#show-overview"+pagCat).show();
		$("#hide-overview"+pagCat).hide();
	}
$(document).ready(function() {
	$(".overview-continued").hide();
	$(".hide_page").hide();
});

window.$zopim||(function(d,s){var z=$zopim=function(c){z._.push(c)},$=z.s=
d.createElement(s),e=d.getElementsByTagName(s)[0];z.set=function(o){z.set.
_.push(o)};z._=[];z.set._=[];$.async=!0;$.setAttribute('charset','utf-8');
$.src='//cdn.zopim.com/?1FfxKdTpWdZWvw8KJP1nvOqBhqh572K8';z.t=+new Date;$.
type='text/javascript';e.parentNode.insertBefore($,e)})(document,'script');
</script>
<!--End of Zopim Live Chat Script-->