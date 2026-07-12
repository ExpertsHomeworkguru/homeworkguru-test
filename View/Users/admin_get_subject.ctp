<?php if(isset($subjects) && !empty($subjects)){ ?>
<div class="streamsSubject">
<table><tr><th>Department</th><th>Stream</th><th>Subject</th><th>Action</th></tr>
<?php
$uniqueSubject = [];
foreach($subjects as $subject){
    if(!in_array($subject['coresubjects']['id'],$uniqueSubject)){
        array_push($uniqueSubject,$subject['coresubjects']['id']);  
        $subjectmappingId = $subject['Stream_subject_mapping']['id']; 
    ?>      
     <tr>
     <td><label class="department" ><?php echo $department; ?></label></td>
     <td><label class="streamName" ><?php echo $streamName; ?></label></td>
     <td><label class="subjectName" ><?php echo $subject['coresubjects']['name']; ?></label></td>
     <td><span class="deleteSubject"><button onclick="unmappedSubject(this,<?php echo $subjectmappingId; ?>)">Delete</button></span> </td>
     </tr>
    <?php }
    }
?>
</table>
</div>
<?php } ?>