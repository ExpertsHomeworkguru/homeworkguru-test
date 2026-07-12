<?php echo $this->Html->script('jquery-ui.min');?>

<div style="margin-left:17%" class="box bgwhttrans shd p3 brdot brdrd3px w580 fl">
        <div class="w100p bggry">
          <div class="title ff2 bg_tlt">Connect with a project or a thesis expert
            <div class="fr actv"></div>
            <!-- title close-->
          </div>
          <!-- box start close-->
		 <?php   echo $this->form->create('Services', array('action' => '/index','enctype'=>"multipart/form-data"));?>
		 <div class="frmbx shdimg">
            <div class="fl">
              <div class="fmb fl">
             	<?php   echo $this->form->text('Thesis.topics',array('class'=>'inptbx  fl uploadphoto','title'=>'Enter Subject', 'value'=>''));?>
				<div class="udarw1"></div>
              </div>

              
              <div class="cb"></div>
              <div class="fmb fl">
              <?php                 
	 				      echo $this->Form->input('Thesis.course_type', array('options' => $course_type,
												 'empty' => 'Grade','label' => false,'type' => 'select','class'=>'inptbx  fl w202','onchange'=>'fetchCourses(this)'));
                        	?>
              </div>
              <div class="cb"></div>
              <!-- <div class="fmb fl">
                <?php 
            //    $grade	=	array('1'=>'Class 9 - 12','2'=>'Graduate','3'=>'Post Graduate','4'=>'PhD');
	 		//		      echo $this->Form->input('Thesis.grade', array(    'options' => array( $grade),'empty' => 'Select Service','label' => false,'type' => 'select','class'=>'inptbx  fl w202'));
                        	?>
				<div class="udarw1"></div>
              </div>
              <div class="cb"></div> -->
              <div class="fmb fl">
                <?php 
                $Specialization	=	array(1=>'Arts',2=>'Architecture',3=>'Agricultural / Veterinary',4=>'Civil Aviation and Merchant Navy',5=>'Commerce',6=>'Engineering',7=>'Fashion and Interior Designing',8=>'Information Technology',9=>'Law',10=>'Management',11=>'Mass Communications',12=>'Medical Science',13=>'Nursing',14=>'Humanities',15=>'Applied Sciences',16=>'Social Science',17=>'Writing Services',18=>'K -12',19=>'Language Training',20=>'Writing Service',21=>'Data Analysis',22=>'Computer Science Languages');
	 				      echo $this->Form->input('Thesis.grade', array(    'options' => array( $Specialization),
												 'empty' => 'Select Specialization','label' => false,'type' => 'select','class'=>'inptbx  fl w202'));
                        	?>
				<div class="udarw1"></div>
              </div>
              <div class="cb"></div>
              <div class="fmb fl">
              <?php
              $plagiarism = array(1=>"Less 10%",2=>"10% - 25%",3=>"Not Applicable");
	 				    echo $this->Form->input('Thesis.Plagiarism', array('options' => $plagiarism,
												 'empty' => 'Plagiarism %','label' => false,'type' => 'select','class'=>'inptbx  fl w202'));
                        	?>
              </div>                
              <div class="cb"></div>
			  <div class="fl posrel">
			  <div class="fl btn p1 nrlf fs14" id="addScnt">Attach a file</div>
			  <div id="p_scents"  class="posabt">
			<p>					
			<label for="p_scnts">
			<!-- <input type="file" name="data[Thesis][file][]" value="" class="inptbx fl mr2"  style="display:none;"/> -->
			</label>
			</p>
			</div>
			  
			  
				
			  </div>
			  
            </div>
            <div class="fl ml2">
              <div class="fmb fl">
                <?php   echo $this->form->text('Thesis.title',array('class'=>'inptbx w319 fl','title'=>'Title', 'value'=>''));?>
              </div>
              <div class="cb"></div>
              
              <div class="fmb fl">
              <?php                 
	 				      echo $this->Form->input('Thesis.course', array('options' => $ccc,
												 'empty' => 'Course','label' => false,'type' => 'select','id' => 'course_id','class'=>'inptbx  fl w202'));
                        	?>
              </div>
              
              <div class="cb"></div>
              <div class="fmb fl">
              <?php
                         echo $this->Form->input('Thesis.TypesOfHelp', array('options' => array($typesOfHelp),
												 'empty' => 'Type Of Help','label' => false,'type' => 'select','class'=>'inptbx  fl w202'));
                        	?>
              </div>
              

              <div class="cb"></div>
              <div class="fmb fl">
              <?php echo $this->form->text('Thesis.date',array('id'=>'date', 'class'=>'inptbx w100 clnd  fl','title'=>'Due Date', 'value'=>''));    	?>
              </div>
              <div class="fmb fl ml2">
                <select id="Hours" class="p1 w50 inptbx" name="data[Thesis][time]">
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
              <div class="cb"></div>
              </div>
             
             
             
             
             
              <div class="cb"></div>


              
              <div class="fr">
             	 <?php   echo $this->form->button('Get Help',array('class'=>'btn p1','id'=>'submit',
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
	  
	   <?php  $user_id 	='';
	   		  $url=''; 
	   	if($this->session->read('user_id')){ 
			$user_id=	$this->session->read('user_id');
			$url='getPackeg';
		}else{
			$url='index';
		}
	   
	    echo $this->form->create('User', array('action' => $url,'enctype'=>"multipart/form-data"));?>
	   <div class="box bgblutrans shd p3 brdot brdrd3px w250 fr " style="display:none;" >
        <div class="w100p fl bgwht ">
          <div class="title2 ff2 bggry2 fc_56">Connect With a Thesis Expert
            <!-- title close-->
          </div>
          <!-- box start close-->
          <div class="frmbx">
            <div class="fl">
              <div class="fmb fl">
                 <?php   echo $this->form->text('Thesis.subject',array('class'=>'inptbx iconbx fl','title'=>'Enter Subject', 'value'=>''));?>
         		 <?php   echo $this->form->hidden('Thesis.formtype',array('class'=>'inptbx iconbx fl','value'=>'p'));?>
              </div>
              <div class="cb"></div>
              <div class="fmb fl">
           <?php 	echo $this->Form->input('Thesis.grades', array(    'options' => array( $grade),
											'label' => false, 'empty' => 'Select Service','type' => 'select','class'=>'inptbx  fl w214'
												));?>
              </div>
              <div class="cb"></div>
              <div class="fmb fl">
              <?php   echo $this->form->button('Connect',array('class'=>'btn p2 w214','id'=>'submitConnect','onclick'=>'return validateConnect();'));?>
              </div>
            </div>
            <div class="cb"></div>
          </div>
          <div class="cb"></div>
        </div>
        <div class="cb"></div>
		  </div>
		 <?php   echo $this->form->end();?>
    
	  
<script type="text/javascript">
function validateConnect(){
	var subject = $("#SubjectSubject").val();
	var grade = $("#SubjectGrades").val();
	if(subject == "Enter Subject")
	{
			alert("Enter Subject");
			$("#SubjectSubject").focus();
			return false;
			
	}
	if(grade == "")
	{
			alert("Please choose grade");
			$("#SubjectGrades").focus();
			return false;
			
	}

		return true;
}
	 	 $('#date').datepicker({
    dateFormat: "yy-mm-dd"
  });
	
$(document).ready(function() {

$(function() {
     $("input:file").change(function (){

       var fileName = $(this).val();
	  // var finalPath = fileName.substr(12);
	   var finalPath=fileName.split('\\').pop(); 
       $("#at_fname").html(finalPath);
     });
  });


$( "#SubjectSubject" ).autocomplete({
			source: programmingLang
});
        $( "#SubjectTopics" ).autocomplete({
			source: programmingLang
		});
    });
	var programmingLang = ["Math",
"Applied Mathematics",
"Calculus",
"Pre-Calculus",
"Algebra",
"Linear Algebra",
"Geometry",
"Trigonometry",
"Discrete Mathematics",
"Topology",
"Others",
"Advanced Mathematics",
"Data Modeling",
"Bessel Functions",
"Differential Equation",
"String Theory",
"Matrix Algebra",
"Abstract/Modern Algebra",
"Integral Equation",
"Advanced Geometry",
"Engineering Mathematics",
"Others",
"Physics",
"Classical Physics",
"Quantum Physics",
"Thermodynamics",
"General Physics",
"Electromagnetic Theory",
"Waves and Sound",
"Statistical Mechanics",
"Calculus based Physics",
"Algebra based Physics",
"Theory of Relativity",
"Optics",
"Astronomy",
"Others",
"Biology",
"Advanced Biology",
"Applied Biology",
"General Biology",
"Zoology",
"Genetics",
"Microbiology",
"Microchemistry",
"Biotechnology",
"Botany",
"Anatomy",
"Immunology",
"Others",
"Chemistry",
"Physical Chemistry",
"Organic Chemistry",
"Inorganic Chemistry",
"Others",
"Earth Science",
"Geography",
"Geomorphology",
"Climatology",
"Environmental Geography",
"Oceanology",
"Geophysics",
"Geology",
"Geotechnical Studies",
"Others",
"Financial Accounting",
"Accounting Equation",
"Accounting Concepts and Principles",
"Journalize",
"Assets and Liabilities",
"Trial Balance",
"Income Statement",
"Balance Sheet",
"Adjusting Entries",
"Accounting Cycle",
"Accrual and Cash Basis",
"Inventory Valuation: LIFO, FIFO, Lower of cost or market, LIFO dollar, Others",
"Petty Cash",
"Valuing Liabilities",
"Depreciation and Depletion",
"Amortization",
"Cash Flow Statements",
"Financial Analysis",
"Valuation of Fixed Assets",
"Impairment",
"Valuation of Intangible Assets - Goodwill, Patents, Others",
"Shareholder Equity",
"Treasury Stock",
"Dividends",
"Valuing Investments",
"Payroll Accounting",
"Revenue Recognition",
"Accounting for Pensions",
"Leasing",
"Others",
"Cost Management",
"Cost Concept",
"Cost Volume Profit Analysis",
"Break Even Analysis",
"Variable Costing",
"Absorption Costing",
"ABC Costing",
"Process Costing",
"Job Costing",
"Budgeting",
"Variance Analysis",
"Others",
"Managerial Accounting",
"Performance Management",
"Decision Making",
"Incremental Analysis: Make or Buy, Special Order",
"Pricing",
"Budget Planning",
"Others",
"Advanced Accounting",
"Equity Method of Investment",
"Consolidation Statements",
"Partnership",
"Others",
"Auditing",
"Professional and Regulatory Organization",
"Internal Control",
"Audit Evidence",
"Audit Test",
"Sampling",
"Management Fraud",
"Forensic Accounting",
"Auditing Revenue and Cycle",
"Auditors Report",
"Others",
"Accounting Information System",
"Accounting for Government",
"Taxation",
"International Financial Reporting Standards",
"Accounting Standard Codifications",
"Corporate Finance",
"Financial Statement Analysis",
"Financial Planning and Forecasting",
"Ratio Analysis",
"Time Value of Money",
"Bond Valuation",
"Stock Valuation",
"Capital Budgeting",
"Risk and Return",
"Cost of Capital",
"Working Capital Management",
"Cash and Liquidity Management",
"Credit and Inventory Management",
"Leasing",
"Others",
"Risk Management",
"Risk Management Techniques",
"Insurance",
"Others",
"International Financial Management",
"International Flow of Funds",
"Derivatives",
"Exchange Rate",
"Exposures",
"Hedging",
"Swaps",
"Arbitrage",
"FOREX",
"Options",
"Futures",
"Forwards",
"Others",
"Investment Analysis and Portfolio Management",
"Personal Finance",
"Merger and Acquisition",
"Behavioral Finance",
"Business Valuation and Analysis",
"Financial Markets and Institutes",
"Entrepreneurial Finance",
"Public Finance",
"Others",
"Mechanical Engineering",
"Fluid Mechanics",
"Thermodynamics",
"Strength of Materials",
"Kinematics",
"Design and Drafting",
"Fluid Dynamics",
"Others",
"Civil Engineering",
"Truss",
"Structures",
"Materials Engineering",
"Surveying & Analysis",
"Concrete Creation",
"Geotechnical Design",
"Others",
"Electrical Engineering",
"Electrical Machines",
"Electrical Measurement",
"Power",
"Signals & Systems",
"Communication Engineering",
"Solid State Devices",
"Control System",
"Digital Electronics",
"Others",
"Chemical Engineering",
"Fluid Flow",
"Quantitative Relations between Transfer Processes",
"Nanotechnology",
"Biomedical Engineering",
"Preparation of Chemical Reactor",
"Others",
"Programming Languages",
"Programming in C,C++",
"Programming in Java",
"Programming in .NET",
"Internet Programming",
"Programming in Python",
"Programming in Assembly Language",
"Others",
"Computer Network Security",
"Cryptography",
"IP Security Architecture",
"Network Management Security",
"Others",
"Automata or Computation",
"Modules of Computation",
"Turing Machine",
"Complexity",
"Others",
"Database Management System",
"ER-Modeling",
"SQL/PSQL",
"Oracle",
"Data Normalization",
"Others",
"Computer Architecture",
"Register, Transfer and Micro Operations",
"Basic Computer Organizations and Design",
"Computer Arithmetic",
"Memory Organization",
"Others",
"Networking",
"OSI and TCP/IP Models",
"Digital Transmission",
"Data Link Control Protocols",
"ISDN",
"Others",
"Operating System",
"Memory Management",
"Virtual Memory",
"Deadlocks",
"Device Management",
"Others",
"Information Technology",
"Assemblers",
"Compilers",
"Interpreters",
"Linkers",
"Network Topologies",
"Others",
"Software Engineering",
"Software Requirements Analysis and Specifications",
"Software Project Management Concepts",
"Software Design",
"System Design",
"Others",
"Data Structures",
"Stacks and Queues",
"Trees",
"Linkers",
"Others",
"Linux Environment",
"UNIX",
"LINUX",
"LINUX File System",
"Multiprocessing",
"Others",
"Design and Analysis of Algorithms",
"Mathematical Preliminaries",
"Dynamic Programming",
"Others",
"Computer Graphics and Multimedia Applications",
"Clipping",
"Geometrical Transformations",
"Others",
"Sociology",
"Origin and Development",
"Nature and Scope",
"Social Change",
"Socialization",
"Social Group",
"Social Control",
"Social Problem",
"Research Method",
"Social Mobility",
"Social interaction",
"Others",
"Psychology",
"Basic Concepts",
"Hereditary and Environment",
"Learning",
"Memory and forgetting",
"Intelligence",
"Others",
"Foreign language",
"French",
"German",
"Spanish",
"Grammar",
"Basic Vocabulary",
"Specialized Vocabulary",
"Travel Vocabulary",
"Others",
"Proofreading",
"Professional Proofreading",
"Self Proofreading",
"Others",
"Supply Chain Management/Operations Management",
"Design of Product and Services",
"Process Technology",
"Enterprise Resource Planning",
"JIT/Lean Production",
"Linear Programming",
"PERT",
"Logistics",
"Six Sigma",
"Total Quality Management",
"Material Resource Planning",
"Decision Tree",
"Value Engineering",
"Inventory Management and Control",
"Others",
"Human Resource Management",
"Organization Behavior",
"Human Resource Planning",
"Compensation and Benefit",
"Training and Development",
"Organization Culture",
"Strategic Human Resource Management",
"Leadership",
"Motivation",
"Employee and Labor Relations",
"Performance Appraisal",
"Conflict and Negotiation",
"Managing Organization Change",
"Marketing Management",
"Marketing Strategy and Plan",
"Environmental Scanning",
"Market Research",
"Consumer Behaviour",
"Market Segmentation and Targeting",
"Brand Management",
"Retail Management",
"Product Management",
"Managing Services, Service Marketing",
"Marketing Communication",
"Marketing Mix",
"Other",
"Strategic Management",
"Five Force Model",
"External Environment Scanning",
"Internal Environment Analysis",
"Competitors Analysis",
"Business level Strategy / Generic Strategies",
"Corporate Level Strategy",
"Corporate Level Strategy",
"Acquisition and Restructuring",
"Others",
"Business Law and Ethics",
"Employment Laws",
"Anti-Trust Laws",
"Business Laws",
"Contract",
"Others",
"IT Management",
"Organizing IT Structure",
"Knowledge Management",
"Information System",
"E-Business, E-Commerce",
"Business Intelligence",
"Others",
"International Business",
"Business Communication",
"Health Care Management",
"Hospitality Management",
"Others",
"Business Ethics",
"Micro Economics",
"Demand and Supply",
"Equilibrium of Demand and Supply",
"Price Elasticity",
"Income Elasticity",
"Cross Price Elasticity",
"Consumer Surplus",
"Producer Surplus",
"Externalities",
"Law of Diminishing Marginal Utility",
"Pure Competition",
"Monopoly",
"Oligopoly",
"Monopolistic Competition",
"Labour Markets and Wage Determination",
"Anti-Trust Laws",
"Others",
"Macro Economics",
"National Income",
"Gross Domestic Product",
"Unemployment",
"Inflation",
"Keynesian Model",
"IS-LM Model",
"Multiplier Effect",
"Aggregate Expenditure Model",
"Aggregate Demand and Aggregate Supply",
"AD-AS Model",
"Monetary Policy",
"Fiscal Policy",
"Interest Rates",
"Others",
"International Economics",
"Trade Theories",
"Comparative Advantage",
"Absolute Advantage",
"Heckscher-Ohlin Theory",
"Foreign Direct Investment",
"Tariffs and Subsidies",
"Trade Policy",
"Economic Integration",
"Balance of Payment",
"Exchange Rate",
"Others",
"Econometrics",
"Environmental Economics",
"Health Care Economics",
"Others",
"Basics of Statistics",
"Theory of probability",
"Others",
"Sampling Theory",
"Simple Random Sampling",
"Stratified Random Sampling",
"Systematic Sampling",
"Cluster Sampling",
"Double sampling",
"Others",
"Descriptive Statistics",
"Charts and diagrams",
"Variance",
"Standard deviation",
"Skewness",
"Kurtosis",
"Percentiles and Quartiles",
"Tree Diagrams",
"Coefficient of Variance",
"Others",
"Central Tendency",
"Mean",
"Median",
"Mode",
"Others",
"Hypothesis Testing",
"t,F,Z distibutions",
"Chi square distributions",
"Others",
"ANOVA",
"Applications of ANOVA",
"Design of Experiments",
"Factorial Experiments",
"Others",
"Regression",
"Correlation, Regression",
"Others",
"Time Series Analysis",
"Forecasting",
"Exponential smoothing",
"Others",
"Operational Research",
"Decision Making",
"Queuing Theory",
"Simulation",
"Game Theory",
"Assignment Problem",
"Transportation Problem",
"Project evaluation and review technique and Critical path",
"Simplex",
"Inventory management",
"Others",
"Stochastic processes",
"Markov Analysis",
"Others",
"Applied Statistics",
"Index Numbers",
"Vital Statistics",
"Statistical Quality Control",
"Psychological and Institutional Statistics",
"Others",
"Linear models",
"Biostatistics",
"Academic writing",
"Essay",
"Term Paper",
"Research Paper",
"Book Report/Review or Movie Review",
"Coursework",
"Speech/Presentation",
"Article Critique",
"Annotated Bibliography",
"Reaction Paper",
"Application Paper",
"Dissertation and Thesis Services",
"Dissertation",
"Dissertation Chapter",
"Thesis/Research Proposal",
"Editing",
"Resume Services",
"Resume Writing",
"Resume Editing",
"CV Writing",
"CV Editing",
"Cover Letter",
"Admission Services",
"Personal Statement",
"Admission Essay",
"Scholarship Essay",
"Admission Papers Editing"];


</script>
<script type="text/javascript" >
	
$(function() {
        var scntDiv = $('#p_scents');
		var counter=0;
        //var i = $('#p_scents p').size() + 1;
		 var i = $('#p_scents p').size();
        
        $('#addScnt').live('click', function() {
		scntDiv.show();
		if(counter < 5){
		        $('<p><label for="p_scnts"><input type="file" id="taxes_paid_' + i +'" size="20" name="data[Thesis][file][]" value="" class="fl mr2"/></label> <a href="#" id="remScnt">Remove</a></p>').appendTo(scntDiv);
                $('#paidcount').val(i);
				i++;
				counter++;	
			    return false;
			}	
			
        });
        
        $('#remScnt').live('click', function() { 
                if( counter > 0 ) {
				        $(this).parents('p').remove();
						counter--;
			    }
				  if( counter == 0 ) {
				  scntDiv.hide();
				  }
                return false;
        });
});

		</script>
<style>
      	.ui-autocomplete {
            font-size: 11px;
            font-family: verdana, arial, helvetica;
            max-height: 150px;
            overflow-y: auto;
			width:200px;
        }
		
    </style>

