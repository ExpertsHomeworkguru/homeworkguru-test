<div class="footer  bggry fs12">
<div class="container pt6">
<p class="fs14 fc_00 bo">Homework Help </p>
<ul class="w100p fl fs13 ftlink">
<?php if(!empty($fPagesh)){ 
		$i=0;
			foreach($fPagesh as $page):?>
		<?php if($i < 4){ ?>
			<li>
			   <?php echo $this->Html->link($page['Page']['name'], array('controller' => 'pages', 'action' => 'pageDetails/'.$page['Page']['id']));?>
			</li>
		<?php }?>
			<li class="overview-continued"> 
			   <?php echo $this->Html->link($page['Page']['name'], array('controller' => 'pages', 'action' => 'pageDetails/'.$page['Page']['id']));?>
			</li>
		
			<?php $i++;?>
			<?php  endforeach;
	} ?>
	
</ul>
<a class="show-overview" href="#" data-item-state="showLess"><h4></h4></a>
<div class="cb2"></div>

<p class="fs14 fc_00 bo">Assignment Help </p>
<ul class="w100p fl fs13 ftlink">
<?php if(!empty($fPagesAh)){ $j=0;foreach($fPagesAh as $page): ?>
<?php if($j < 4){ ?>
			<li>
			   <?php echo $this->Html->link($page['Page']['name'], array('controller' => 'pages', 'action' => 'pageDetails/'.$page['Page']['id']));?>
			</li>
		<?php }?>
			<li class="overview-continued_a"> 
			   <?php echo $this->Html->link($page['Page']['name'], array('controller' => 'pages', 'action' => 'pageDetails/'.$page['Page']['id']));?>
			</li>
		<?php $j++;?>
<?php endforeach;} ?>
</ul>
<a class="show-overview_a" href="#" data-item-state="showLess"><h4></h4></a>
<div class="cb2"></div>
<?php $fArray	=	array(0=>'Accounting Assignment Help','1'=>'Biology Assignment Help','2'=>'Calculus Assignment Help','3'=>'Chemistry Assignment Help',
							'4'=>'Civil Engineering Assignment Help','5'=>'Computer Science Assignment Help','6'=>'Economics Assignment Help',
							'7'=>'Electrical Engineering Assignment Help','8'=>'Finance Assignment Help','9'=>'Math Assignment Help','10'=>'Matlab Assignment Help',
							'11'=>'Mechanical Engineering Assignment Help','12'=>'Chemical Engineering Assignment Help');?>


<p class="fs14 fc_00 bo">Online Tutoring  </p>
<ul class="w100p fl fs13 ftlink">
<?php for($k=0;$k<count($fArray);$k++){?>

<?php if($k < 10){ ?>
			<li>
			   <?php echo $this->Html->link($fArray[$k], array('controller' => 'pages', 'action' => 'pageDetails/'.$k));?>
			</li>
		<?php }?>
			<li class="overview-continued_b"> 
			   <?php echo $this->Html->link($fArray[$k], array('controller' => 'pages', 'action' => 'pageDetails/'.$k));?>
			</li>
		<?php $k++;?>
<?php }?>
</ul>
<a class="show-overview_b" href="#" data-item-state="showLess"><h4></h4></a>

<div class="cb2"></div>


<p class="fs14 fc_00 bo">Exam Preperations </p>
<ul class="w100p fl fs13 ftlink">
<?php if(!empty($epPages)){ 
		$r=0;
			foreach($epPages as $page):?>
		<?php if($r < 18){ ?>
			<li>
			   <?php echo $this->Html->link($page['Page']['name'], array('controller' => 'pages', 'action' => 'pageDetails/'.$page['Page']['id']));?>
			</li>
		<?php }else{?>
			<li class="overview-continued_c"> 
			   <?php echo $this->Html->link($page['Page']['name'], array('controller' => 'pages', 'action' => 'pageDetails/'.$page['Page']['id']));?>
			</li>
		
			<?php } $r++;?>
			<?php  endforeach;
	} ?>
	
</ul>
<a class="show-overview_c" href="#" data-item-state="showLess"><h4></h4></a>


<div class="cb2"></div>
<div class="cb2"></div>
<div class="sep"></div>
<div class="cb2"></div>
<div class="fl fc_00 b">
<?php if(!empty($fPages))foreach($fPages as $page):?>
<?php  echo $this->Html->link($page['Page']['name'], array('controller' => 'pages', 'action' => 'pageDetails/'.$page['Page']['id']));?>
 | <?php endforeach; ?> <strong><a href="http://www.tutorology.com">www.tutorology.com</a>, All rights reserved.</strong>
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
$(document).ready(function() {
	
	/*	Homework Help    */
	
    $(".overview-continued").hide();

    setState();

    $(".show-overview").click(function() {
        $(".overview-continued").slideToggle("1000");
        setState();
        return false;
    });

    function setState() {
        var control = $(".show-overview");
        var state = control.attr("data-item-state");

        control.html(state == "showLess" ? "<b>More...</b>" : "<b>Less...</b>");
        control.attr("data-item-state", state == "showLess" ? "showMore" : "showLess");
    };
		/* End Here*/	
	
	/*	Assignment Help   */
	$(".overview-continued_a").hide();
	setStateA();

    $(".show-overview_a").click(function() {
        $(".overview-continued_a").slideToggle("1000");
        setStateA();
        return false;
    });

    function setStateA() {
        var control = $(".show-overview_a");
        var state = control.attr("data-item-state");

        control.html(state == "showLess" ? "<b>More...</b>" : "<b>Less...</b>");
        control.attr("data-item-state", state == "showLess" ? "showMore" : "showLess");
    };
	/* End Here*/
		
	/*Online Tutoring  */
	
	 $(".overview-continued_b").hide();

    setStateB();

    $(".show-overview_b").click(function() {
        $(".overview-continued_b").slideToggle("1000");
        setStateB();
        return false;
    });

    function setStateB() {
        var control = $(".show-overview_b");
        var state = control.attr("data-item-state");

        control.html(state == "showLess" ? "<b>More...</b>" : "<b>Less...</b>");
        control.attr("data-item-state", state == "showLess" ? "showMore" : "showLess");
    };
	/* End Here*/
	
	/*Exam Preperations */
	$(".overview-continued_c").hide();
	setStateC();

    $(".show-overview_c").click(function() {
        $(".overview-continued_c").slideToggle("1000");
        setStateC();
        return false;
    });

    function setStateC() {
        var control = $(".show-overview_c");
        var state = control.attr("data-item-state");

        control.html(state == "showLess" ? "<b>More...</b>" : "<b>Less...</b>");
        control.attr("data-item-state", state == "showLess" ? "showMore" : "showLess");
    };
	/* End Here*/
});

window.$zopim||(function(d,s){var z=$zopim=function(c){z._.push(c)},$=z.s=
d.createElement(s),e=d.getElementsByTagName(s)[0];z.set=function(o){z.set.
_.push(o)};z._=[];z.set._=[];$.async=!0;$.setAttribute('charset','utf-8');
$.src='//cdn.zopim.com/?1FfxKdTpWdZWvw8KJP1nvOqBhqh572K8';z.t=+new Date;$.
type='text/javascript';e.parentNode.insertBefore($,e)})(document,'script');
</script>
<!--End of Zopim Live Chat Script-->
