<div class="footer  bggry fs12">
<div class="container pt6">
<p class="fs14 fc_00 bo"> <?php echo $this->Html->link('Homework Help', array('controller' => 'pages/homework-help/', 'action' =>'' ));?></p>
<ul class="w100p fl fs13 ftlink">
<?php if(!empty($fPagesh)){ 
		$i=0;
			foreach($fPagesh as $page):?>
		<?php if($i < 4){ ?>
			<li>
			   <?php echo $this->Html->link($page['Page']['name'], array('controller' => 'pages', 'action' => str_replace(" ","-",rtrim($page['Page']['name']))));?>
			</li>
		<?php }?>
			<li class="overview-continued"> 
			   <?php echo $this->Html->link($page['Page']['name'], array('controller' => 'pages', 'action' => str_replace(" ","-",rtrim($page['Page']['name']))));?>
			</li>
		
			<?php $i++;?>
			<?php  endforeach;
	} ?>
	
</ul>
<a class="show-overview" href="#" data-item-state="showLess"><h4></h4></a>
<div class="cb2"></div>

<!--<p class="fs14 fc_00 bo">Assignment Help </p>
<ul class="w100p fl fs13 ftlink">
<?php /*if(!empty($fPagesAh)){ $j=0;foreach($fPagesAh as $page): ?>
<?php if($j < 4){ ?>
			<li>
			   <?php echo $this->Html->link($page['Page']['name'], array('controller' => 'pages', 'action' => str_replace(" ","-",rtrim($page['Page']['name']))));?>
			</li>
		<?php }?>
			<li class="overview-continued_a"> 
			   <?php echo $this->Html->link($page['Page']['name'], array('controller' => 'pages', 'action' => str_replace(" ","-",rtrim($page['Page']['name']))));?>
			</li>
		<?php $j++;?>
<?php endforeach;}*/ ?>
</ul>
<a class="show-overview_a" href="#" data-item-state="showLess"><h4></h4></a>-->
<div class="cb2"></div>
<?php $fArray	=	array(0=>'Accounting Tutoring Help','1'=>'Biology Tutoring Help','2'=>'Calculus Tutoring Help','3'=>'Chemistry Tutoring Help',
							'4'=>'Civil Engineering Tutoring Help','5'=>'Computer Science Tutoring Help','6'=>'Economics Tutoring Help',
							'7'=>'Electrical Engineering Tutoring Help','8'=>'Finance Tutoring Help','9'=>'Math Assignment Help','10'=>'Matlab Tutoring Help',
							'11'=>'Mechanical Engineering Tutoring Help','12'=>'Chemical Engineering Tutoring Help');?>


<p class="fs14 fc_00 bo"><?php echo $this->Html->link('Online Tutoring', array('controller' => 'pages', 'action' => 'online-tutoring'));?> </p>
<ul class="w100p fl fs13 ftlink">
<?php for($k=0;$k<count($fArray);$k++){?>

<?php if($k < 6){ ?>
			<li>
			   <?php echo $this->Html->link($fArray[$k], array('controller' => 'pages', 'action' =>  rtrim(str_replace(" ","-",$fArray[$k]))));?>
			</li>
		<?php }else{?>
			<li class="overview-continued_b"> 
			   <?php echo $this->Html->link($fArray[$k], array('controller' => 'pages', 'action' => rtrim(str_replace(" ","-",$fArray[$k]))));?>
			</li>
		
<?php } }?>
</ul>
<a class="show-overview_b" href="#" data-item-state="showLess"><h4></h4></a>

<div class="cb2"></div>


<p class="fs14 fc_00 bo"><?php echo $this->Html->link('Exam Preparations', array('controller' => 'pages', 'action' => 'exam-preperations'));?> </p>
<ul class="w100p fl fs13 ftlink">
<?php if(!empty($epPages)){ 
		$r=0;
			foreach($epPages as $page):?>
		<?php if($r < 18){ ?>
			<li>
			   <?php echo $this->Html->link($page['Page']['name'], array('controller' => 'pages', 'action' =>rtrim($page['Page']['name'])));?>
			</li>
		<?php }else{?>
			<li class="overview-continued_c"> 
			   <?php echo $this->Html->link($page['Page']['name'], array('controller' => 'pages', 'action' =>rtrim($page['Page']['name'])));?>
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