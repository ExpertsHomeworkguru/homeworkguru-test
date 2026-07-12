
<?php ?>
<!-- <script src="/js/jquery-ui.min.js" type="text/javascript"></script> -->
<?php echo $this->Html->script('jquery-ui.min');?>
<form action="Careers" enctype="multipart/form-data" id="UserIndexForm" method="post" accept-charset="utf-8">
   <div class="box bgwhttrans shd p3 brdot brdrd3px mrgauto ml4 w784">
      <div class="w100p bggry">
         <div class="title ff2 bg_tlt">
            Upload Resume
            <!-- title close-->
         </div>
         <!-- box start close-->
         <div class="frmbx" id="formbx">
            <div class="fl mr1 w100p">
               <div class="fmb fl w100p">
                  <span class="fl carSpan" >Name&nbsp;</span><input type="text" id="name"  value="" class="inptbx  fl uploadphoto w319" name="data[Tutor][name]"/>				
                  <div class="udarw1"></div>
               </div>
               <div class="fmb fl w100p">
                  <span class="fl carSpan" >Email ID&nbsp;</span><input type="text" id="email"  value="" class="inptbx  fl uploadphoto w319" name="data[Tutor][email]"/>				
                  <div class="udarw1"></div>
               </div>
               <div class="fmb fl w100p">
                  <span class="fl" style="padding-top:5px; padding-right:103px;">Phone Number&nbsp;</span>
                  <input type="text" id="text" name="ccode" maxlength="3" class="inptbx iconbx fl" style="width:50px;"> &nbsp;<input type="text" id="phone"  value="" style="width:208px;" class="inptbx iconbx fl" name="data[Tutor][phone]"/>				
                  <div class="udarw1"></div>
               </div>
               <div class="fmb fl w100p">
                  <span class="fl carSpan" >Country&nbsp;</span>
                  <input type="text" id="country"  value="" class="inptbx  fl uploadphoto w319" name="data[Tutor][country]"/>				
                  <div class="udarw1"></div>
               </div>
               <div class="cb"></div>
               <div class="fmb fl w100p">
                  <span class="fl carSpan" >Time Zone&nbsp;</span> <input type="text" id="timezone"  value="" class="inptbx  fl uploadphoto w319" name="data[Tutor][timezone]"/>				
                  <div class="udarw1"></div>
               </div>
               <div class="cb"></div>
               <div class="fmb fl w100p">
                  <span class="fl" style="padding-top:5px;padding-right:103px">Highest Qualification&nbsp;</span>
                  <select id="qualification" class="inptbx  fl w319" name="data[Tutor][qualification]">
                     <option value="1">Under Graduate</option>
                     <option value="2">Graduate</option>
                     <option value="3">Post Graduate</option>
                     <option value="4">Doctrate</option>
                  </select>
                  <div class="udarw1"></div>
               </div>
               <div class="cb"></div>
               <div class="fmb fl w100p">
                  <span class="fl carSpan" >Degree&nbsp;</span>
                  <select id="degree" class="inptbx  fl w319" name="data[Tutor][degree]" >
                     <option value="1">B.A</option>
                     <option value="2">B.Arch</option>
                     <option value="3">BCA</option>
                     <option value="4">B.B.A</option>
                     <option value="5">B.Com</option>
                     <option value="6">B.Ed</option>
                     <option value="7">BDS</option>
                     <option value="8">BHM</option>
                     <option value="9">B.Pharma</option>
                     <option value="10">B.Sc</option>
                     <option value="11">B.Tech/B.E</option>
                     <option value="12">LLB</option>
                     <option value="13">MBBS</option>
                     <option value="14">Diploma</option>
                     <option value="15">BVSC</option>
                     <option value="16">CA</option>
                     <option value="17">CS</option>
                     <option value="18">ICWA</option>
                     <option value="19">Integrated</option>
                     <option value="20">LLM</option>
                     <option value="21">M.A</option>
                     <option value="23">M.Arch</option>
                     <option value="24">M.Com</option>
                     <option value="25">M.Ed</option>
                     <option value="25">M.Pharma</option>
                     <option value="26">M.Sc</option>
                     <option value="27">M.Tech</option>
                     <option value="28">MBA/PGDM</option>
                     <option value="29">MCA</option>
                     <option value="30">MS</option>
                     <option value="31">PG Diploma</option>
                     <option value="32">MVSC</option>
                     <option value="33">Ph.D/Doctorate</option>
                     <option value="34">MPHIL</option>
                     <option value="35">CWA</option>
                     <option value="36">CFA</option>
                     <option value="37">CFP</option>
                     <option value="38">B.STAT</option>
                     <option value="39">M.D.S.</option>
                     <option value="40">Integrated PG Course</option>
                     <option value="42">M.D/M.S.-Medical</option>
                     <option value="41">M.STAT</option>
                     <option value="42">M.MATH</option>
                     <option value="43">Integrated PG + Doctorate Course</option>
                     <option value="44">D.Phil</option>
                     <option value="45">Polytechnic</option>
                     <option value="56">I.T.I</option>
                     <option value="47">Other</option>
                  </select>
                  <div class="udarw1"></div>
               </div>
               <div class="cb"></div>
               <div class="fmb fl w100p">
                  <span class="fl" style="padding-top:5px;padding-right:103px" >Type Of Help &nbsp;</span>
                  <select name="type" class="inptbx  fl w319" id="online_email" name="data[Tutor][type]" >
                     <option value="1">Online Tutoring</option>
                     <option value="2">Email based assignment help</option>
                  </select>
                  <div class="udarw1"></div>
               </div>
               <div class="fmb fl w100p">
                  <span class="fl carSpan" >Subject&nbsp;</span>	
                  <input type="text" id="subject" value="" title="Enter Subject" class="inptbx iconbx fl w319" name="data[Tutor][subject]">
                  <div class="udarw1"></div>
               </div>
               <div class="fmb fl w100p">
                  <span class="fl carSpan" >Specialization&nbsp;</span>	
                  <input type="text" id="subject" value="" title="Enter Specialization" class="inptbx iconbx fl w319" name="data[Tutor][specialization]">
                  <div class="udarw1"></div>
               </div>
               <div class="fmb fl w100p">
                  <span class="fl carSpan" >Select the Grades you can help with&nbsp;</span>
                  <select   id="grade" class="inptbx  fl w319" name="data[Tutor][grade][]" multiple>
                  <option value="">Select Grade</option>
                     <?php foreach($grades as $kGrades=>$vGrades){?>
                      <option value="<?php echo $kGrades ?>"><?php echo $vGrades ?></option>
                     <?php } ?> 
                  </select>
                  <div class="udarw1"></div>
			   </div>			   
               <div class="fmb fl w100p">
                  <span class="fl carSpan" >Charges /Hour <span  >[$]</span>	</span>                  
                  <input type="text" id="charges"   placeholder="Enter Charges" class="inptbx iconbx fl w319" name="data[Tutor][charges]">
                  <div class="udarw1"></div>
               </div>
               <div class="fmb fl w100p">
                  <span class="fl carSpan" >Description</span>	
                  <textarea type="textarea" id="description"   placeholder="Enter Description" class="inptbx iconbx fl w319" name="data[Tutor][description]"></textarea>
                  <div class="udarw1"></div>
               </div>
               <div class="fmb fl w100p">
                  <span class="fl carSpan" >Start Time</span>	
                  <select name="data[Tutor][startTimeHour]" id="startTimeHour" >
					  <?php foreach($hourArray as $hkey=>$hvalue){ ?>
					  <option value=<?php echo $hkey; ?>><?php echo $hvalue; ?></option>
					<?php } ?>
				  </select>HH
				  <select name="data[Tutor][startTimeMin]" id="startTimeMin" >
					  <?php foreach($minArray as $mkey=>$mvalue){ ?>
					  <option value=<?php echo $mkey; ?>><?php echo $mvalue; ?></option>
					<?php } ?>
				  </select>MM
                  <div class="udarw1"></div>
			   </div>
			   
               <div class="fmb fl w100p">
                  <span class="fl carSpan" >End Time</span>	
				  <select name="data[Tutor][endTimeHour]" id="endTimeHour">
					  <?php foreach($hourArray as $hkey=>$hvalue){ ?>
					  <option value=<?php echo $hkey; ?>><?php echo $hvalue; ?></option>
					<?php } ?>
				  </select>HH
				  <select name="data[Tutor][endTimeMin]" id="endTimeMin" >
					  <?php foreach($minArray as $mkey=>$mvalue){ ?>
					  <option value=<?php echo $mkey; ?>><?php echo $mvalue; ?></option>
					<?php } ?>
				  </select>MM
                  <div class="udarw1"></div>
			   </div>
			   
			   <div class="fmb fl w100p">
                  <span class="fl carSpan" >Upload Image&nbsp;</span>	<input type="file" name="data[Tutor][tutorImage]" value="" class="inptbx fl mr2"/>
                  <div class="udarw1"></div>
               </div>
               <div class="fmb fl w100p">
                  <span class="fl carSpan" >Upload Resume&nbsp;</span>	<input type="file" name="data[Tutor][file]" value="" class="inptbx fl mr2"/>
                  <div class="udarw1"></div>
			   </div>
               <div class="fmb fl w100p">
                  <input type="checkbox" name="data[Tutor][agree]" id="agree" value="1"  />&nbsp;I agree to the terms and condition and declare the all the information given by me is true .
                  <div class="udarw1"></div>
               </div>
               <div class="cb"></div>
               <div class="fmb fr w500">
               </div>
               <div class="cb"></div>
               <div class="w100p fl">
                  <input type="submit" class="btn p2 w214 fr  "  value="Submit" onclick="return validateResume();"/>
               </div>
               *All fields are mandatory .
               <div class="cb"></div>
            </div>
            <div class="cb"></div>
         </div>
         <div class="cb"></div>
      </div>
      <div class="cb"></div>
   </div>
</form>
<script type="text/javascript">
   function validateResume(){
   var name			=	$('#name').val();
   var email			=	$('#email').val();
   var phone			=	$('#phone').val();
   var country			=	$('#country').val();
   var timezone		=	$('#timezone').val();
   var subject			=	$('#subject').val();
   var grade			=	$('#grade').val();
   var qualification	=	$('#qualification').val();
   var degree =     $('#degree').val();
   var agree			=	$('#agree').val();
   var startTimeHour    =   parseInt($("#startTimeHour").val());
   var startTimeMin     =   parseInt($("#startTimeMin").val());
   var endTimeHour      =   parseInt($("#endTimeHour").val()); 
   var endTimeMin       =   parseInt($("#endTimeMin").val()); 
   var online_email		=	$('#online_email').val();
   var charges			=	$('#charges').val();
   var description		=	$('#description').val();
  
   	   
   var regex = /^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
   if(name	==""){
   alert("Please enter name.");
   $('#name').focus();
   return false;
   }
   if(email	==""){
   alert("Please enter email");
   $('#email').focus();
   return false;
   }
   if(!regex.test(email)){
   alert("Please enter valid e-mail address");
   $('#email').focus();
   return false;
   }
   
   if(phone	==""){
   alert("Please enter phone number");
   $('#phone').focus();
   return false;
   }
   if(country	==""){
   alert("Please enter country");
   $('#country').focus();
   return false;
   }
   if(timezone	==""){
   alert("Please enter timezone");
   $('#timezone').focus();
   return false;
   }
   if(qualification	==""){
   alert("Please select qualification");
   $('#qualification').focus();
   return false;
   }
   if(degree	==""){
   alert("Please select degree");
   $('#degree').focus();
   return false;
   }
   
   if(online_email==""){
   alert("Please check online tutor or email based.");
   return false;
   }
   if(subject	==""){
   alert("Please select subject");
   $('#subject').focus();
   return false;
   }
   if(grade	==""){
   alert("Please select grade");
   $('#grade').focus();
   return false;
   }
   
   if(charges	==""){
   alert("Please enter charges.");
   $('#charges').focus();
   return false;
   }
   if(description	==""){
   alert("Please enter description.");
   $('#description').focus();
   return false;
   }
   if(startTimeHour == 0 && endTimeMin == 0){
     	alert("Please enter Valid Timing");  
		$('#startTimeHour').focus();
		return false;
   } else if(endTimeHour < startTimeHour){
		alert("Please enter Valid Timings");
		$('#startTimeHour').focus();
		return false;
   } else if(endTimeHour == startTimeHour){
		if(endTimeMin < startTimeMin){
			alert("Please enter Valid Timing");  
			$('#startTimeMin').focus();
			return false;
		}
  }
   if($("#agree").attr('checked') == false){
   alert("Please agree to terms and condition");
   $("#agree").focus();
   return false;
   }
   return true;
   }
   
   $(document).ready(function() {
      $("#subject").autocomplete({
        source: [<?php echo $subjects; ?>]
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
<style>
   .ui-autocomplete {
   font-size: 11px;
   font-family: verdana, arial, helvetica;
   max-height: 150px;
   overflow-y: auto;
   width:200px;
   }
</style>