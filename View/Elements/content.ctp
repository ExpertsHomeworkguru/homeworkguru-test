<div class="box bgwhttrans shd p3 brdot brdrd3px w580 fl">
        <div class="w100p bggry">
          <div class="title ff2 bg_tlt">Post your question here!
            <div class="fr actv"></div>
            <!-- title close-->
          </div>
          <!-- box start close-->
		 <?php   echo $this->form->create('User', array('action' => 'index','enctype'=>"multipart/form-data"));?>
		 <div class="frmbx shdimg">
            <div class="fl">
              <div class="fmb fl" id="subject"  herf="<?php echo $this->element('popup');?> "  >
             	<?php   echo $this->form->text('Subject.topics',array('class'=>'inptbx iconbx fl','value'=>'Topic'));?>
				<div class="udarw"><a></a></div>
              </div>
              <div class="cb"></div>
              <div class="fmb fl">
                <?php   echo $this->form->text('Subject.grade',array('class'=>'inptbx  fl','value'=>'Grade'));?>
				<div class="udarw"><a></a></div>
              </div>
              <div class="cb"></div>
              <div class="fmb fl">
             	<?php   echo $this->form->text('Subject.date',array('id'=>'date', 'class'=>'inptbx w100  iconbx fl','value'=>'Due Date'));?>
				
                <div class="clnd"><a></a></div>
              </div>
              <div class="fmb fl ml2">
			   <select id="Hours" class="p1 w50" name="data[Subject][time]">
                <option value="" selected="selected">Time</option>
                <option value="0">0 am</option>
                <option value="1">1 am</option>
                <option value="2">2 am</option>
                <option value="3">3 am</option>
                <option value="4">4 am</option>
                <option value="5">5 am</option>
                <option value="6">6 am</option>
                <option value="7">7 am</option>
                <option value="8">8 am</option>
                <option value="9">9 am</option>
                <option value="10">10 am</option>
                <option value="11">11 am</option>
                <option value="12">12 pm</option>
                <option value="13">1 pm</option>
                <option value="14">2 pm</option>
                <option value="15">3 pm</option>
                <option value="16">4 pm</option>
                <option value="17">5 pm</option>
                <option value="18">6 pm</option>
                <option value="19">7 pm</option>
                <option value="20">8 pm</option>
                <option value="21">9 pm</option>
                <option value="22">10 pm</option>
                <option value="23">11 pm</option>
            </select>
			    <!--<div class="clk"></div>-->
              </div>
              <div class="cb"></div>
              <a href="" class='attcbtn'><?php   echo $this->form->file('Subject.file',array('value'=>'Browse file to upload'));?></a>
              <div class="cb"></div>
            </div>
            <div class="fl ml2">
              <div class="fmb fl">
                <?php   echo $this->form->text('Subject.title',array('class'=>'inptbx w319 fl','value'=>'Title'));?>
              </div>
              <div class="cb"></div>
              <div class="fmb fl">
                <?php   echo $this->form->textarea('Subject.details',array('class'=>'inptarea fl','value'=>'Details'));?>
              </div>
              <div class="cb"></div>
              <div class="fr">
             	 <?php   echo $this->form->button('Get Answer',array('class'=>'btn p1','id'=>'submit',
				 'onclick'=>'return validateUplodForm();'));?>
              </div>
              <!-- div fl ml3 close-->
            </div>
            <div class="cb"></div>
          </div>
		   <?php   echo $this->form->end();?>
		   <div class="cb"></div>
        </div>
        <div class="cb"></div>
      </div>
	   <div class="box bgblutrans shd p3 brdot brdrd3px w250 fr ">
        <div class="w100p fl bgwht ">
          <div class="title2 ff2 bggry2 fc_56">Connect or schedule a class 
            with an online tutor
            <!-- title close-->
          </div>
          <!-- box start close-->
          <div class="frmbx">
            <div class="fl">
              <div class="fmb fl">
                <input type="text" class="inptbx iconbx fl" />
                <div class="udarw"><a></a></div>
              </div>
              <div class="cb"></div>
              <div class="fmb fl">
                <input type="text" class="inptbx iconbx fl" />
                <div class="udarw"><a></a></div>
              </div>
              <div class="cb"></div>
              <div class="fmb fl">
                <input type="button" class="btn p2"  value="Connect"/>
              </div>
            </div>
            <div class="cb"></div>
          </div>
          <div class="cb"></div>
        </div>
        <div class="cb"></div>
      </div>
	 