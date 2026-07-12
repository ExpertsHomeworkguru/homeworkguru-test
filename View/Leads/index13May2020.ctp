<div class="card card-2">
<div class="card-body">
   <div class='text-center' >
      <?php echo $this->Session->flash(); ?>
   </div>
         <!-- <h4 class="title">To check plagiarism using Turnitin please share your details below</h4> -->
         <?php   echo $this->form->create('Lead', array('action' => '/index','enctype'=>"multipart/form-data"));?>
         <div class="input-group">
            <?php echo $this->Form->input('name', array('placeholder' => 'Full Name','class'=>'input--style-2','label'=>false)); ?>
         </div>
         <div class="input-group">
            <?php echo $this->Form->input('email', array('placeholder' => 'Email Address','class'=>'input--style-2','label'=>false)); ?>
         </div>
         <div class="input-group">
            <?php echo $this->Form->input('mobile', array('type'=>'number','placeholder' => 'Mobile','maxlength'=>"12",'class'=>'input--style-2','label'=>false)); ?>
         </div>
         <div class="input-group">
            <?php echo $this->Form->input('country', array('type'=>'select','options' => $country_array,'placeholder' => 'Select Counter','class'=>'input--style-2 rs-select2','label'=>false,'default'=>91)); ?>
         </div>
         <div class="p-t-30">
            <button class="btn btn--radius btn--green" type="submit">Submit</button>
         </div>
         <?php   echo $this->form->end();?>
      </div>
   </div>
 