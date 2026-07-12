<?php 
$url= $_SERVER['REQUEST_URI'];
//print_r($url);die;
?>
<style>
    .subject-field{
        height: 40px;
        padding: 0 10px !important;
        border-radius: 5px;
        color: grey;
        width: 30%;
    }
    .inner-section{
        margin: 10px 0;
    }
    .add-subject-btn{
        padding: 10px;
    }
    #subjectMap button{
        padding: 5px;
    }
</style>
<div class="container mt-5">
    <div class="row"> 
        <div class="col-lg-8">
            <div class="contactForm  successmessage" >
                <div class='text-center' >
                    <?php //echo $this->Session->flash(); ?>
                    <?php echo $this->Flash->render(); ?>
                </div>
            </div>
            </br>
            <div class="box-detail clearfix">
                <h2 class="heading-24">Add Latitude and Longitude</h2>
            <?php
                echo $this->form->create('User', array('action' => 'addLatLong','id'=>"formMysubjects","enctype"=>"multipart/form-data"));?>
                    <div class="form-group inner-section">
                         	<?php echo $this->Form->select('User.country_id', $country, array(
							    'empty' => 'Select Country', 
							    'class' => 'subject-field select2',
							        'required' =>true,
							    'onchange'=>'getCity(this.value)'
							    )
								); 
							?>
                    </div>
                    <div class="form-group inner-section">
                   		<?php echo $this->Form->select('User.city_id', $city_array, array(
						    'empty' => 'Select State', 
						    'id' => 'citydata',
						        'required' =>true,
						    'class' => 'subject-field select2',
						    'onchange'=>'getCityProvince(this.value)')
						); ?>
						</div>
						
                   <div class="form-group inner-section">
	                   		<?php echo $this->Form->select('User.tutorcity', $tutorcity_array, array(
							    'empty' => 'Select City', 
							    'id' => 'tutorcity',
						        'required' =>true,
							    'class' => 'subject-field select2'
							    )
							); ?>
						</div>
              
                    <div class="form-group inner-section">
                        <?= $this->form->input("latitude",array("id"=>"latitude","Placeholder"=>"Enter Latitude","label"=>false,"class"=>"subject-field","required"=>true,"type"=>"text")); ?>
                        <span class="errorspan" id="spanSubject"></span>             
                    </div> 

                    <div class="form-group inner-section">
                        <?= $this->form->input("longitude",array("id"=>"longitude","Placeholder"=>"Enter Longitude","label"=>false,"class"=>"subject-field","required"=>true,"type"=>"text")); ?>
                        <span class="errorspan" id="spanSubject"></span>             
                    </div> 
                    
                    <div class="form-group inner-section"></div>
                    <div class="form-group inner-section">
                        <div class="row">
                            <input type="submit" value="Add Latitude and Longitude" class="add-subject-btn" id="submitMyProfile" >
                        </div>      
                    </div>               
                </form>
            </div>
            </div>
        </div>
      <!-- /col -->
    </div>
   <!-- /row --> 
</div>

<div id='subjectMap'>
<?php
    if(isset($cityMap) && !empty($cityMap)){ ?>
        <div class="streamsSubject">
            <table>
                <tr>
                    <th>Country</th>
                    <th>City</th>
                    <th>Province</th>
                    <th>Latitude</th>
                    <th>Longitude</th>
                    <!-- <th>Action</td> -->
                </tr>
            <?php
                $uniqueSubject = [];
                //echo "<pre>";print_r($subjectsMap);exit;
                foreach($cityMap as $city){
                    $cityId= $city['Locality']['id'];
                  ?>
                        <tr>
                          
                            <td><label class="streamName" ><?php echo $city['countries']['country_name']; ?></label></td>
                            <td><label class="subjectName" ><?php echo $city['cities']['city']; ?></label></td>
                             <td><label class="subjectName" ><?php echo $city['city_provinces']['province']; ?></label></td>
                            <td><label class='subjectName'><?php echo $city['latitude_longitude']['latitude']; ?></label></td>
                            <td><label class='subjectName'><?php echo $city['latitude_longitude']['longitude']; ?></label></td>
                               <!-- <td>
                                <span class="editSubject">
                                    <a href="/users/editLocality/<?php echo $cityId ?>"  class="subject-delete-btn">Edit
                 					</a>
             					</span>
                                <br>
                                <br>
                               <span class="editSubject">
                                    <a href="/users/deleteLocality/<?php echo $cityId ?>"  class="subject-delete-btn">Delete
                 					</a>
             					</span>
                            </td> -->
                        </tr>
                <?php 
                } ?>
            </table>
        </div>
    <?php } ?>
</div>
<style>
.editSubject a {
    display: inline-block; /* Ensures it behaves like a block element */
    padding: 10px 15px; /* Adds padding to resemble a button */
    background-color: #aaa; /* Button background color (Bootstrap warning color) */
    color: white; /* Text color */
    border-radius: 5px; /* Rounded corners */
    text-align: center; /* Center the text */
    text-decoration: none; /* Remove underline */
    transition: background-color 0.3s; /* Smooth background change on hover */
}

.editSubject a:hover {
    background-color: #ec971f; /* Darker shade on hover */
}
</style>
 <script>
 function getCity(aid){
  
if(aid!=''){
     $.ajax({ type: 'POST',
        //dataType: "json",
     url: "<?= $this->Html->url('/tutors/getCity/');?>"+aid, 
    // data: formData, 
     success: function(data,textStatus,xhr)
     { 
    
        $("#citydata").html(data);
        
        
     },
      error: function(xhr,textStatus,error)
      { 
      alert(textStatus);
       } 
    }); 
}
} 

function getCityProvince(aid){
   if(aid!=''){
   
       $.ajax({ type: 'POST',
         
       url: "<?= $this->Html->url('/users/getCityProvince/');?>"+aid, 
    
       success: function(data,textStatus,xhr)
       { 
    
         $("#tutorcity").html(data);                 
       },
        error: function(xhr,textStatus,error)
        { 
        alert(textStatus);
         } 
      });   
   }
}
   
$(document).ready(function(){
   
    $('.select2').select2();
});

 
$("#tutorcity").change(function(){
        var tutorcity_id = $(this).val();
        $.ajax({url: "<?= $this->Html->url('/admin/Users/getCityProvinces/');?>"+tutorcity_id, success: function(result){

           //$('#subjectMap').html('');
           $('#subjectMap').html(result);
         }});
    });
    
   
   
  

  
</script> 


