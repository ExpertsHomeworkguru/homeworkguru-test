<?php
 App::import('Vendor', 'connection'); 

	//$qualification	=	array('1'=>'Sophomore','2'=>'Junior','3'=>'Senior','4'=>'College','5'=>'University','6'=>'Graduation','7'=>'Doctoral Program/Dphil');	
	$qualification	=	array('1'=>'Under Graduate','2'=>'Graduate','3'=>'Post Graduate','4'=>'Doctrate');	
?>
   <?php echo $this->element('inc/searchformadmin',array('totalCount' => $totalCount,'grade'=>$grade,
    'subject'=>$subject,'subjectAndStream'=>$subjectAndStream));?>
<div></div>
