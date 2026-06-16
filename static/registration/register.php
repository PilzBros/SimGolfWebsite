		<html>
		<head>
			<title>SimGolf: Login/Registration</title> 
			<link rel="stylesheet" type="text/css" href="/mainstyle.css">
			<script language="javascript" type="text/javascript">
				
				// Global variable(s)
				var gbPreloadFlag = false;
				
				// Change navbar images.  (rollovers)
				function changeNavbarImages(xsImageName, xsSuffix) {
					var vsCurSection = "register";
					
					if(xsImageName != vsCurSection && gbPreloadFlag) {
						document.images[xsImageName].src = "/shared/images/navbar/" + xsImageName + xsSuffix + ".gif";
					}
				}
		
				// Preload navbar images for rollovers.  This is included in this file because rollovers are used primarily only on
				// navigation buttons, which every pages has.
				function preloadImages() {
					var vaFilenames = new Array( "home", "about", "exchange", "chatbbs", "downloads", "register", "help", "sitemap", "eacom", "eastore");
					var vsPrefix = "/shared/images/navbar/";
					var vsSuffix = "over.gif";
					if (document.images) {
						for (var i=0; i < vaFilenames.length; i++) {
							var voTheImage = new Image();
							voTheImage.src = vsPrefix + vaFilenames[i] + vsSuffix;
						}
					}
					gbPreloadFlag = true;	// Set global variable
				}
				function main() {
					preloadImages();
		  						
				}
				
			</script>
								</head>
		
		<body marginheight="2" topmargin="2" marginwidth="4" leftmargin="4" style="margin:2; padding:2" onload="main();" >
		
		
<!-- Begin (top) Toolbar Section [toolbar.php]-->
<table border="0" cellspacing="0" cellpadding="0">
	<tr>
		<td>
			<a href="/"><img src="/shared/images/navbar/simgolflogo.gif" border="0" width="188" height="68" alt=""></a></td>
		<td>
			<a href="/registration/start.php" ONMOUSEOVER="changeNavbarImages('register','over');" ONMOUSEOUT="changeNavbarImages('register','');" ONMOUSEUP="changeNavbarImages('register','');"><img src="/shared/images/navbar/registerdown.gif" border="0" name="register" alt="Register" width="140" height="68"></a></td>
		<td>
			<a href="/help/" ONMOUSEOVER="changeNavbarImages('help','over');" ONMOUSEOUT="changeNavbarImages('help','');"><img src="/shared/images/navbar/help.gif" border="0" name="help" alt="Help" width="84" height="68"></a></td>
		<td>
			<a href="/sitemap/" ONMOUSEOVER="changeNavbarImages('sitemap','over');" ONMOUSEOUT="changeNavbarImages('sitemap','');"><img src="/shared/images/navbar/sitemap.gif" border="0" name="sitemap" alt="Site Map" width="106" height="68"></a></td>
		<td>
			<a href="http://www.ea.com" target="_blank" ONMOUSEOVER="changeNavbarImages('eacom','over');" ONMOUSEOUT="changeNavbarImages('eacom','');" ONMOUSEUP="changeNavbarImages('eacom','');"><img src="/shared/images/navbar/eacom.gif" border="0" name="eacom" alt="EA.com" width="96" height="68"></a></td>
		<td>
			<a href="http://www.ea.com/storeEntry.jsp?sSku=14349&sDestinationURL=DETAIL&sEntryPoint=EXPSITE" target="_blank" ONMOUSEOVER="changeNavbarImages('eastore','over');" ONMOUSEOUT="changeNavbarImages('eastore','');" ONMOUSEUP="changeNavbarImages('eastore','');"><img src="/shared/images/navbar/eastore.gif" border="0" name="eastore" alt="EA Store" width="136" height="68"></a></td>
	</tr>
</table>
<!-- End (top) Toolbar Section -->
		
		<table border="0" cellspacing="0" cellpadding="0">
		<tr>
			<td><img src="/shared/images/spacer.gif" alt="" width="163" height="1"></td>
			<td><img src="/shared/images/spacer.gif" alt="" width="600" height="1"></td>
			<td><img src="/shared/images/spacer.gif" alt="" width="1" height="1"></td>
		</tr>
		<tr>
			<td valign="top" rowspan="2">
		
		<!-- Begin Navbar Section [navbar.php] -->

			<!-- HOME BUTTON -->
			<a href="/" ONMOUSEOVER="changeNavbarImages('home','over');"  onmouseout="changeNavbarImages('home','');"><img src="/shared/images/navbar/home.gif" border="0" name="home" alt="Home" width="145" height="66"></a><br>

			<!-- ABOUT BUTTON -->
			<a href="/about/" ONMOUSEOVER="changeNavbarImages('about','over');" onmouseout="changeNavbarImages('about','');"><img src="/shared/images/navbar/about.gif" border="0" name="about" alt="About" width="145" height="60"></a><br>

			<!-- exchange BUTTON -->
			<a href="/exchange/" ONMOUSEOVER="changeNavbarImages('exchange','over');"  onmouseout="changeNavbarImages('exchange','');"><img src="/shared/images/navbar/exchange.gif" border="0" name="exchange" alt="Exchange" width="145" height="55"></a><br>

			<!-- chatbbs BUTTON -->
			<a href="/chatbbs/" ONMOUSEOVER="changeNavbarImages('chatbbs','over');"  onmouseout="changeNavbarImages('chatbbs','');"><img src="/shared/images/navbar/chatbbs.gif" border="0" name="chatbbs" alt="Chat/BBS" width="145" height="52"></a><br>

			<!-- downloads BUTTON -->
			<a href="/dloads/" ONMOUSEOVER="changeNavbarImages('downloads','over');"  onmouseout="changeNavbarImages('downloads','');"><img src="/shared/images/navbar/downloads.gif" border="0" name="downloads" alt="Downloads" width="145" height="75"></a><br>

			<!-- firaxis logo -->
			<a href="http://www.firaxis.com" target="_blank"><img src="/shared/images/navbar/firaxislogo.gif" border="0" alt="Firaxis" width="145" height="64"></a><br>

			<!-- maxis logo -->
			<a href="http://www.maxis.com" target="_blank"><img src="/shared/images/navbar/maxislogo.gif" border="0" alt="Maxis" width="145" height="64"></a><br>

		<!-- End Navbar Section -->

			</td>
			<td valign="top" align="center">
				<!-- Begin Banner Section [banner.php] -->
				<table border="0" cellspacing="0" cellpadding="0">
				<tr>
					<td>
						<script language="JavaScript1.1" src="/images_common/bannerad_1of2.js"></script>
					</td>
					<td><img src="/shared/images/banner/rightbanner.gif" alt="" width="6" height="60" border="0"></td>
				</tr>
				<tr>
					<td valign="top" colspan=2><img src="/shared/images/banner/bottombanner.gif" alt="" width="474" height="6" border="0"></td>
				</tr>
				</table>
				<!-- End Banner Section -->
			</td>
			<td><img src="/shared/images/spacer.gif" alt="" width="1" height="76"></td>
		</tr>
		<tr>
			<td valign="top" align="left">
		<!-- Begin Main Content -->
	<!-- Begin Nested Table 1 -->
	<table border="0" cellpadding="0" cellspacing="0">
		<tr>
			<td colspan="3"><img src="/images_common/simgolf/images/registerheader.gif" width="566" height="24" border="0" alt="Register"></td>
		</tr>
		<tr>
			<td valign="top" width="2"><img src="/images_common/simgolf/images/longthickline.gif" width="2" height="255" border="0"></td>
			<td valign="top" width="25"><img src="/images_common/onepixel.gif" width="25" height="1" border="0"></td>
			<td valign="top" width="578">
				<!-- Begin Nested Table 2 -->
				<table border="0" cellpadding="0" cellspacing="0">
					<tr>
						<td><img src="/images_common/onepixel.gif" width="1" height="20" border="0"></td>
					</tr>
					<tr>
						<td><span class="Title">Registration Form</span></td>
					</tr>
					<tr>
						<td>&nbsp;</td>
					</tr>
					<tr>
						<!-- Begin content cell -->
						<td>
							<!-- Begin Table for Registration Form -->
							<form name="adult" action="register.php?registration=submit" method="post">
							<table border="0" cellspacing="2" border=1>
								<TR>
									<TH ALIGN=RIGHT WIDTH=150></TH>
									<TD>
										<span class="NormalBoldRed">(* Red star means field is required)</span>
									</TD>
								</TR>
								
								<TR>
									<TH ALIGN=RIGHT WIDTH=150>Screen Name<span class="NormalBoldRed">*</span> </TH>
									<TD>
										<input name=username type=text size=25 maxlength=32 value="" > (not your first name)
									</TD>
								</TR>
								
								<TR>
									<TH ALIGN=RIGHT WIDTH=150>Password<span class="NormalBoldRed">*</span> </TH>
									<TD><input name=password type=password maxlength=32 value="" ></TD>
								</TR>
								
								<TR>
									<TH ALIGN=RIGHT WIDTH=150>Password (confirm)<span class="NormalBoldRed">*</span> </TH>
									<TD><input name=password1 type=password maxlength=32 value="" ></TD>
								</TR>
								
								<TR>
									<TH ALIGN=RIGHT WIDTH=150>First Name<span class="NormalBoldRed">*</span> </TH>
									<TD><input name=firstname type=text maxlength=24 value="" ></TD>
								</TR>
								
								<TR>
									<TH ALIGN=RIGHT WIDTH=150>Last Name<span class="NormalBoldRed">*</span> </TH>
									<TD><input name=lastname type=text maxlength=32 value="" ></TD>
								</TR>
								
								<TR>
									<TH ALIGN=RIGHT WIDTH=150>Date of Birth<span class="NormalBoldRed">*</span> </TH>
									<TD>Month: 	<select name="newmonth">
												<option select value="">mm</option>
										<option value=01>01</option>
										<option value=02>02</option>
										<option value=03>03</option>
										<option value=04>04</option>
										<option value=05>05</option>
										<option value=06>06</option>
										<option value=07>07</option>
										<option value=08>08</option>
										<option value=09>09</option>
										<option value=10>10</option>
										<option value=11>11</option>
										<option value=12>12</option>
												</select>
										Day: 	<select name="newday">
													<option select value="">dd</option>
										<option value=01>01</option>
										<option value=02>02</option>
										<option value=03>03</option>
										<option value=04>04</option>
										<option value=05>05</option>
										<option value=06>06</option>
										<option value=07>07</option>
										<option value=08>08</option>
										<option value=09>09</option>
										<option value=10>10</option>
										<option value=11>11</option>
										<option value=12>12</option>
										<option value=13>13</option>
										<option value=14>14</option>
										<option value=15>15</option>
										<option value=16>16</option>
										<option value=17>17</option>
										<option value=18>18</option>
										<option value=19>19</option>
										<option value=20>20</option>
										<option value=21>21</option>
										<option value=22>22</option>
										<option value=23>23</option>
										<option value=24>24</option>
										<option value=25>25</option>
										<option value=26>26</option>
										<option value=27>27</option>
										<option value=28>28</option>
										<option value=29>29</option>
										<option value=30>30</option>
										<option value=31>31</option>
												</select>
										Year (yyyy): <input name=newyear type=text size=4 maxlength=4 value=""> 
									</TD>
								</TR>
								
								<TR>
									<TH ALIGN=RIGHT WIDTH=150 valign="top">
									E-mail Address<span class="NormalBoldRed">*</span><font size="4"> </font></TH>
									<TD>
										<input name=email type=text maxlength=64 value="" ><BR>
										<span class="NormalBoldRed">Required for account activation and lost passwords.</span>
									</TD>
								</TR>
								<TR>
									<TH ALIGN=RIGHT WIDTH=150 valign="top">
									E-mail (confirm)<span class="NormalBoldRed">*</span><font size="4"> </font></TH>
									<TD>
										<input name=email_confirm type=text maxlength=64 value="" ><BR>
										<span class="NormalBoldRed">Please re-type your e-mail for confirmation.</span>
									</TD>
								</TR>
								<TR>
									<TH ALIGN=RIGHT WIDTH=150 valign="top">Mailing Address</TH>
									<TD>
										<input name=address1 type=text size=35 maxlength=64 value=""><br>
										<input name=address2 type=text size=35 maxlength=64 value=""><br>
										<input name=address3 type=text size=35 maxlength=64 value=""><br>
										<input name=address4 type=text size=35 maxlength=64 value="">
									</TD>
								</TR>
								
								<TR>
									<TH ALIGN=RIGHT WIDTH=150>City </TH>
									<TD>
									<input name=city type=text maxlength=32 value="">
									</TD>
								</TR>
								<TR>
									<TH ALIGN=RIGHT WIDTH=150>State</TH>
									<TD>
										<select name="state">
											<option value="">None
								
										<option value=AL>Alabama 
										<option value=AK>Alaska 
										<option value=AZ>Arizona 
										<option value=AR>Arkansas 
										<option value=CA>California 
										<option value=CO>Colorado 
										<option value=CT>Connecticut 
										<option value=DE>Delaware 
										<option value=FL>Florida 
										<option value=GA>Georgia 
										<option value=HI>Hawaii 
										<option value=ID>Idaho 
										<option value=IL>Illinois 
										<option value=IN>Indiana 
										<option value=IA>Iowa 
										<option value=KS>Kansas 
										<option value=KY>Kentucky 
										<option value=LA>Louisiana 
										<option value=ME>Maine 
										<option value=MD>Maryland 
										<option value=MA>Massachusetts 
										<option value=MI>Michigan 
										<option value=MN>Minnesota 
										<option value=MS>Mississippi 
										<option value=MO>Missouri 
										<option value=MT>Montana 
										<option value=NE>Nebraska 
										<option value=NV>Nevada 
										<option value=NH>New Hampshire 
										<option value=NJ>New Jersey 
										<option value=NM>New Mexico 
										<option value=NY>New York 
										<option value=NC>North Carolina 
										<option value=ND>North Dakota 
										<option value=OH>Ohio 
										<option value=OK>Oklahoma 
										<option value=OR>Oregon 
										<option value=PA>Pennsylvania 
										<option value=RI>Rhode Island 
										<option value=SC>South Carolina 
										<option value=SD>South Dakota 
										<option value=TN>Tennessee 
										<option value=TX>Texas 
										<option value=UT>Utah 
										<option value=VT>Vermont 
										<option value=VA>Virginia 
										<option value=WA>Washington 
										<option value=DC>Washington, DC 
										<option value=WV>West Virginia 
										<option value=WI>Wisconsin 
										<option value=WY>Wyoming 
										</select> (for US only)
										
									</TD>
								</TR>
								
								<TR>
									<TH ALIGN=RIGHT WIDTH=150>Non-US State/Province</TH>
									<TD>
										<input name=province type=text size=10 maxlength=30 value="" > (if applicable)
									</TD>
								</TR>
								
								<TR>
									<TH ALIGN=RIGHT WIDTH=150>Zip Code</TH>
									<TD>
										<input name=zipcode type=text size=10 maxlength=10 value=""> (for US only)
									</TD>
								</TR>
								
								<TR>
									<TH ALIGN=RIGHT WIDTH=150>
									Country </TH>
									<TD>
									<select name="country">
										<option value="">Pick One
									<option value="USA">United States 
									<option value="Albania">Albania 
									<option value="Algeria">Algeria 
									<option value="Andorra">Andorra 
									<option value="Angola">Angola 
									<option value="Ant Barb">Antigua &amp; Barbuda 
									<option value="Argentina">Argentina 
									<option value="Armenia">Armenia 
									<option value="Aruba">Aruba 
									<option value="Australia">Australia 
									<option value="Austria">Austria 
									<option value="Bahamas">Bahamas 
									<option value="Bahrain">Bahrain 
									<option value="Bangldsh">Bangldsh 
									<option value="Barbados">Barbados 
									<option value="Belarus">Belarus 
									<option value="Belgium">Belgium 
									<option value="Belize">Belize 
									<option value="Bermuda">Bermuda 
									<option value="Bolivia">Bolivia 
									<option value="Bos Herz">Bosnia &amp; Herzegovina 
									<option value="Brazil">Brazil 
									<option value="BVI">British Virgin Islands 
									<option value="Brunei">Brunei 
									<option value="Bulgaria">Bulgaria 
									<option value="Cameroon">Cameroon 
									<option value="Canada">Canada 
									<option value="Cayman I">Cayman Islands 
									<option value="Chad">Chad 
									<option value="Chile">Chile 
									<option value="China">China 
									<option value="Colombia">Colombia 
									<option value="Congo">Congo 
									<option value="Costa Ri">Costa Rica 
									<option value="Cote Iv">Cote d'Ivoire 
									<option value="Croatia">Croatia 
									<option value="Cuba">Cuba 
									<option value="Cyprus">Cyprus 
									<option value="Czech Rep">Czech Republic 
									<option value="Denmark">Denmark 
									<option value="Dominica">Dominica 
									<option value="Dom Rep">Dominican Republic 
									<option value="Ecuador">Ecuador 
									<option value="Egypt">Egypt 
									<option value="Salvador">El Salvador 
									<option value="Estonia">Estonia 
									<option value="Ethiopia">Ethiopia 
									<option value="Falklands">Falkland Islands (Malvinas) 
									<option value="FR Yugos">Fed. Rep. of Yugoslavia 
									<option value="Fiji">Fiji 
									<option value="Finland">Finland 
									<option value="France">France 
									<option value="Fr Guiana">French Guiana 
									<option value="Fr Pol">French Polynesia 
									<option value="Georgia">Georgia 
									<option value="Germany">Germany 
									<option value="Ghana">Ghana 
									<option value="Gibraltar">Gibraltar 
									<option value="Greece">Greece 
									<option value="Greenland">Greenland 
									<option value="Grenada">Grenada 
									<option value="Guadeloup">Guadeloup 
									<option value="Guam">Guam 
									<option value="Guatemala">Guatemala 
									<option value="Guyana">Guyana 
									<option value="Haiti">Haiti 
									<option value="Honduras">Honduras 
									<option value="HongKong">Hong-Kong 
									<option value="Hungary">Hungary 
									<option value="Iceland">Iceland 
									<option value="India">India 
									<option value="Indonesia">Indonesia 
									<option value="Iran">Iran 
									<option value="Iraq">Iraq 
									<option value="Ireland">Ireland 
									<option value="Israel">Israel 
									<option value="Italy">Italy 
									<option value="Jamaica">Jamaica 
									<option value="Japan">Japan 
									<option value="Jordan">Jordan 
									<option value="Kenya">Kenya 
									<option value="Korea">Korea 
									<option value="Kuwait">Kuwait 
									<option value="Latvia">Latvia 
									<option value="Lebanon">Lebanon 
									<option value="Liberia">Liberia 
									<option value="Lchtenstn">Liechtenstein 
									<option value="Lithuania">Lithuania 
									<option value="Luxmbourg">Luxmbourg 
									<option value="Macedonia">Macedonia 
									<option value="Malaysia">Malaysia 
									<option value="Maldives">Maldives 
									<option value="Malta">Malta 
									<option value="Martiniq">Martinique 
									<option value="Mexico">Mexico 
									<option value="Moldova">Moldova 
									<option value="Monaco">Monaco 
									<option value="Mongolia">Mongolia 
									<option value="Montserat">Montserrat 
									<option value="Morocco">Morocco 
									<option value="Namibia">Namibia 
									<option value="Nepal">Nepal 
									<option value="Netherl">Netherlands 
									<option value="Net Antil">Netherlands Antilles 
									<option value="New Zlnd">New Zealand 
									<option value="Nicaragua">Nicaragua 
									<option value="Nigeria">Nigeria 
									<option value="Norway">Norway 
									<option value="Oman">Oman 
									<option value="OAfrica">Other-Africa 
									<option value="OAsia">Other-Asia 
									<option value="OE Europe">Other-Eastern Europe 
									<option value="OMid East">Other-Mid East 
									<option value="OS Pacifc">Other-South Pacific 
									<option value="Pakistan">Pakistan 
									<option value="Palestine">Palestine 
									<option value="Panama">Panama 
									<option value="N Guinea">Papua New Guinea 
									<option value="Paraguay">Paraguay 
									<option value="Peru">Peru 
									<option value="Phlppines">Philippines 
									<option value="Poland">Poland 
									<option value="Portugal">Portugal 
									<option value="P Rico">Puerto Rico 
									<option value="Qatar">Qatar 
									<option value="Romania">Romania 
									<option value="Rus Fed">Russian Federation 
									<option value="Samoa">Samoa 
									<option value="S Arabia">Saudi Arabia 
									<option value="Senegal">Senegal 
									<option value="Singapore">Singapore 
									<option value="Slovenia">Slovenia 
									<option value="S Africa">South Africa 
									<option value="Spain">Spain 
									<option value="S Lanka">Sri Lanka 
									<option value="S Kit Nev">St Kitts and Nevis 
									<option value="St Lucia">St Lucia 
									<option value="Sudan">Sudan 
									<option value="Suriname">Suriname 
									<option value="Sweden">Sweden 
									<option value="Switzlnd">Switzerland 
									<option value="Tanzania">Tanzania 
									<option value="Taiwan">Taiwan 
									<option value="Thailand">Thailand 
									<option value="Tr Tobago">Trinidad and Tobago 
									<option value="Tunisia">Tunisia 
									<option value="Turkey">Turkey 
									<option value="TurCaicos">Turks and Caicos Islands 
									<option value="Ukraine">Ukraine 
									<option value="Arab Emir">United Arab Emirates 
									<option value="UK">United Kingdom 
									<option value="USVI">U.S. Virgin Islands 
									<option value="Uruguay">Uruguay 
									<option value="Venezuela">Venezuela 
									<option value="Vietnam">Vietnam 
									<option value="Yemen">Yemen 
									<option value="Zimbabwe">Zimbabwe 
									</select>
									</TD>
								</TR>
								
								<TR>
									<TH ALIGN=RIGHT WIDTH=150>Phone Number </TH>
									<TD><input name=phone type=text maxlength=20 value=""></TD>
								</TR>
								
								<TR>
									<TH ALIGN=RIGHT WIDTH=150>Gender </TH>
									<TD>
									<input type=radio name=gender value="1">Male 
									<input type=radio name=gender value="0">Female 
									</TD>
									</TR>
								
								<TR>
									<TH ALIGN=RIGHT WIDTH=150 valign="top">Product Information (only required for Product Registration)</TH>
									<TD>
					<!-- Start Nested Table 2 -->
					<table border="1" cellspacing="0" cellpadding="3">
						<TR><TH>Product Name</TH><TH>Serial Number</TH></TR>
							<!-- Not Owned -->
						<TR>
							<TD><input type="checkbox" name="product_id[]" value="6">Sid Meier's SimGolf</TD>
							<TD><input name="serial_no6" type="text" size="25" maxlength="32" value=""></TD>
						</TR>
								</table><!-- End Nested Table 2 -->
	
<span class="NormalBoldRed">Important:</span> never give out your serial number to anyone else.									</TD>
								</TR>
								
								<TR>
									<TD colspan="2">&nbsp;</TD>
								</TR>
								<TR>
									<TH ALIGN=RIGHT WIDTH=150>Please send me The Sims Insider newsletter and other EA games and services information.</TH>
									<TD><input type="radio" name="subscribe" value="1" CHECKED>Yes <input type="radio" name="subscribe" value="0">No</TD>
								</TR>
						</td>
						<!-- End content cell -->
				</TABLE>
				<!-- End Nested Table 2 -->
				<P>
				<!-- Paste Legal stuff here -->
				
				Terms of Service<br>

<textarea readonly cols="50" rows="10" wrap="physical">
Electronic Arts Inc.

Website Terms of Service
	
	We make this website at simgolf.ea.com (our "Site") and related services available pursuant to the following Terms of Service ("TOS") and any other rules posted on our Site. Your use of this Site signifies your agreement with this TOS and any posted rules.  If you do not agree to the TOS and posted rules, then please do not use this Site.  Although EA does not charge to use this Site, we may choose to charge for any or all of our services on this Site in the future. We may modify the TOS at any time, and your continued use of this Site signifies your agreement to the modified TOS.  Please read the TOS and check back often.
	
	1. 	Privacy Policy. To read our Privacy Policy, click on the "Privacy Policy" icon on our home page.  If you are under 18, you must: (1) let your parent or guardian know about EA's Privacy Policy before you register to use this Site or any of this Site's services; and (2) have your parent's or guardian's permission before you use any of the bulletin board or chat features on this Site.  Please don't post your name, address or any personal information about yourself anywhere on this Site.
	
	2. 	Use of this Site.
	
	2.1	Registration.  You must register to use some of the features on this Site.  We may change registration requirements from time to time.  You may not provide false registration information about yourself.
	
	2.2	Content. Content is defined as any graphics (including skins, buildings, and textures), sounds, music, video, audio or text that EA, you, or any other user may upload or transmit on this Site.  You agree not to upload or transmit on this Site any Content that is subject to any third party's copyright, trademark, or other proprietary right, unless you have express permission from all parties with rights in that Content, and those parties agree to this TOS.  You bear the entire risk of the completeness, accuracy or usefulness of any Content found on this Site. Each user is solely responsible for the Content that he or she posts.  EA does not pre-screen Content supplied by users.  However, EA reserves the right to remove from this Site any Content (including bulletin board postings) at any time and for any reason.  Removal may be immediate and without notice. 
	
	2.3	No Commercial Use.  This Site is for your personal, non-commercial use only. You may not modify, copy, distribute, transmit, display, perform, reproduce, publish, license, create derivative works from, transfer, or sell any Content, software, products, or services obtained from this Site. You may not use this Site, or any of its Content, to further any commercial purpose, including any advertising or advertising revenue generation activity on your own Site.
	
	2.4 	Your Activity. You use this Site at your sole risk. You agree that you will be personally responsible for your use of this Site and for all of your communication and activity on this Site. EA reserves the right to deny you access to this Site, or any part of this Site, at any time without notice.   If EA determines, in its sole discretion, that you engaged in prohibited activities, were not respectful of other users, or otherwise violated this TOS, EA may deny you access to this Site.  EA's judgments are final.  You may not use this Site to: 
	
	(a) publish, post, distribute, or otherwise disseminate Content that is harassing, defamatory, infringing, pornographic, obscene, invasive of personal privacy or publicity rights, or otherwise unlawful or objectionable; 
	
	(b) threaten, harass, stalk, abuse others, or otherwise cause distress or unwanted attention to any person; 
	
	(c) upload files that contain software or Content owned by a third party unless you have express permission to do so and the third party agrees to this TOS regarding the uploaded software or Content; 
	
	(d) promote or encourage any illegal activity including hacking, cracking or distribution of counterfeit software;
	
	(e) upload files that contain a virus or corrupted data; 
	
	(f) interfere with this Site's availability to other users (e.g., excessive shouting [use of all caps] or flooding [continuous posting of repetitive text]);
	
	 (g) post messages on a bulletin board for any purpose other than personal communication; 
	
	(h) transmit advertising, promotional materials, chain letters, pyramid schemes, or make any commercial use of this Site; 
	
	(i) engage in any unlawful purpose, or use this Site in a manner that is contrary to any law or regulation; or 
	
	(j) impersonate another person or Site personnel, modify files without permission, or violate the TOS or the Site's posted rules. 
	
	2.5 Nature of Communications; No Privacy. Your and other users' communications are not endorsed, approved, or pre-screened by EA. You acknowledge and agree that your communications with other users via chats, conferences, bulletin boards, and any other avenues of communication on this Site are public and not private communications, and that you have no expectation of privacy concerning your use of this Site.  You acknowledge that personal information that you communicate on this Site may be collected by other users and result in unsolicited communications, and that EA is not responsible for the actions of other users. 
	
	2.6 	Rights Granted to EA. You grant to EA a royalty free, perpetual, irrevocable, worldwide, transferable, non-exclusive and fully sub-licensable right and license to use, reproduce, modify, adapt, publish, translate, create derivative works from, distribute, perform, and display, in whole or in part, and without any notice or compensation to you, any Content that you post, transmit, upload or otherwise communicate on this Site.  You waive and relinquish any "moral rights" that may exist in any Content, and agree not to assert any moral rights in Content.
	
	2.7	Publicity Rights.  If you win a contest, or are inducted into our Hall of Fame, you give us permission to post your screen name and/or hometown on our Site in connection with your submission or the contest.  If you do not want us to post your actual name on this Site, then please do not use your actual name as your screen name.
	 
	3.	 Links to Third-Party Sites.  EA may include hyperlinks on this Site to web sites operated by parties other than EA, including advertisers.  EA does not control such web sites and is not responsible for their Content.  Those sites may collect data or solicit personal information from you.  Those sites are not subject to EA's Privacy Policy and EA is not responsible for the privacy policies on those sites, or the use of any information those sites may collect.
	
	4.	Community Web Pages.  
	
	4.1 Registration.  To post a web page using the format provided with the game associated with this Site and thus share game data with other players (a "Community Web Page"), you must register your copy of the product online and provide us with your product serial number and the other registration information requested.
	
	4.2	Community Web Pages.  EA is providing server space to users to post Community  Web Pages ("Web Hosting Service"). As with all Content on this Site, you bear the entire risk of the completeness, accuracy or usefulness of any Community Web Page posted.  Each user is solely responsible for the Community Web Page that he or she posts.  EA does not pre-screen Community Web Pages.  However, EA reserves the right to remove from this Site any Community Web Page at any time and for any reason.  Removal may be immediate and without notice.  You may not use your Community Web Page to engage in any activity prohibited by this TOS.  You also may not post or maintain a Community Web Page that:
	
	(a) is not devoted to the game associate with this Site;
	
	(b) has no activity for more than thirty (30) days;
	
	(c) acts as a door or sign post to another home page, or is used for data warehousing (storing data that is accessed from other sites);
	
	(d) restricts access to the Web Page through password protection or other means;
	
	(e) contains links to pages containing Content that is not permitted on this Site;
	
	(f) reflects any conduct that EA determines is harmful to EA, another user, or any third party; or
	
	(g) is used to send unsolicited email that uses this Site address, or refers to this Site.
	
	4.3 No Guarantee of Availability.  EA does not guarantee access to, or the availability of, any Community Web Page posted by you or another user.  EA does not guarantee that a certain amount of space will be dedicated to Community Web Pages.  EA reserves the right to change, withdraw, suspend, or discontinue this Web Hosting Service at any time, without notice. Users do not have the right to continued or uninterrupted use of any Community Web Page on this Site, or the right to post or maintain a Community Web Page. Without limiting the foregoing, EA has the right to: (1) limit or change the amount of server space available for Community Web Pages; (2) modify or remove Content on, or decrease the size of, Community Web Pages; (3) limit or change the duration of time that Community Web Pages may be hosted; and  (4) remove or prevent any Community Web Page from being posted to this Site.  EA is not obligated to make or keep backup copies of any Community Web Pages posted on this Site, or of any Content or Community Web Page modified or removed by EA.
	
	4.4	Required Links or Content.  EA may require each Community Web Page to contain a link to the Site's home page or other links, and/or to display certain Content including, but not limited to, banner advertising or other advertising.  You may not alter, remove or otherwise interfere with links or Content that EA places on Community Web Pages.
	
	5. Downloadable Software. 
	
	5.1	License Terms.  Any software that you may download from this Site ("EA Software") is the copyrighted work of Electronic Arts Inc. and/or its licensors. Use of EA Software is governed by the terms of any end-user license agreement that may accompany the EA Software. The following terms apply to your use of EA Software (to the extent not inconsistent with any accompanying end-user license agreement): (a) EA hereby grants to you a personal, non-exclusive, non-transferable, limited license to use the object code version of the EA Software solely on your single personal computer; (b) EA Software is provided strictly on an "as-is" basis, without any warranties of any kind, whether expressed or implied, including without limitation any warranties of merchantability, fitness for a particular purpose (even if EA has been informed of such purpose), non-infringement or compatibility with your computer hardware or software; (c) EA has no liability of any kind or nature in connection with your use of the EA Software (including liability for any consequential or incidental damages), and the entire risk of use (including without limitation any damage to your computer hardware or software) resides with you; and (d) your license to use the EA Software will terminate automatically and without notice in the event that you violate any of these license terms. 
	
	5.2	Export Controls: This Site is located in California, USA. Users who access this Site are solely responsible for knowing and complying with all federal, state, and local laws that may apply to them in their own locale.  EA Software may be subject to United States export controls.  By downloading EA Software from this Site, you warrant that you are not located in any country, or exporting EA Software to any person or place, to which the United States has embargoed goods.
	
	6.	No Unauthorized Copying or Distribution. You understand and agree that all Content, EA Software and all HTML and other code contained in this Site, is owned by EA and/or its licensors and is protected by copyright and other laws and international treaty provisions. Any reproduction or redistribution of the above listed materials is prohibited by law and may result in civil and criminal penalties. Violators will be prosecuted to the maximum extent possible. Without limiting the foregoing, copying the above listed materials to any other server or location for publication, reproduction or distribution is expressly prohibited. 
	
	7.	Disclaimer of Warranties and Limitation of Liability. EA hereby disclaims all warranties and conditions with regard to this Site, EA Software, Content, products, services and other material on this Site, including without limitation all implied warranties and conditions of merchantability, fitness for a particular purpose, title, and non-infringement of third party rights.  This Site and all EA Software, Content, products, services and other material on this Site are provided "as is" and on an "as available" basis without warranty of any kind. EA and its licensors assume no responsibility for any damages suffered by you, including, but not limited to, loss of data, errors, use or reliance on inaccurate information, Site down time or interruptions caused by EA, its licensors, Content suppliers (including other users), and affiliates, or by your or any other user's own actions, errors and/or omissions.  You acknowledge and agree that EA is not liable for any action by EA, its licensors, its Content providers (including other users) or affiliates with respect to conduct, communication, Community Web Pages, or other Content on this Site.  EA shall not be liable for any indirect, incidental, special, punitive, exemplary, or consequential damages in connection with EA Software, this Site, or any of its Content.  Your sole and exclusive remedy for breach of any warranty, or your dissatisfaction with this Site or any service on it, is to discontinue your use of this Site.  
	
	8.	Indemnification. At EA's request, you agree to defend, indemnify and hold harmless EA, its affiliates, licensors, and suppliers, from all liabilities, claims and expenses, including attorneys' fees, arising from any breach of this TOS by you. EA reserves the right, at its own expense, to assume the exclusive defense and control of any matter otherwise subject to indemnification by you hereunder, and in such event, you shall have no further obligation to provide indemnification for that matter.
	
	9.	 Entire Agreement and Modifications. This TOS and any rules and instructions posted on this Site constitutes the entire agreement between you and EA regarding your use of this Site, and supercedes any other agreement or understanding.  The TOS and posted rules may not be modified orally by any EA or Maxis employee.  EA reserves the right to modify this TOS at any time. We may add new provisions or revise any of the terms and conditions of this TOS. You agree that it is your responsibility to review this TOS from time to time to keep yourself informed of any changes. You agree that your continued use of this Site after any changes to this TOS constitutes your acceptance of and agreement to such changes. 
	
	10.	 Governing Law. This TOS will be governed by and construed in accordance with the laws of the State of California, as applied to agreements made and performed entirely within California. Any litigation or other dispute with respect to this Site and/or this TOS will take place in the state or federal courts located in Santa Clara County, California. You consent to personal jurisdiction and venue in the state and federal courts of Santa Clara County, California.
	
	11.	Our Relationship. You acknowledge and agree that no joint venture, partnership, employment, or agency relationship exists between you and EA as a result of this TOS or your use of this Site. You agree that you may not and will not hold yourself out as a representative, agent, or employee of EA, and EA shall not be liable for any representation, act, or omission on your part. 
	
	12.	No Waiver.  EA's failure to enforce at any time any of the provisions of this TOS shall not be construed as a waiver of any such provision.  Any express waiver of a provision by EA shall not constitute a waiver of any future obligation to comply with such provision or any other provision of this TOS.
	
	(c) 2000 Electronic Arts Inc. Material published on this Site is copyrighted by EA or its licensors.  All rights reserved. Web Site (c) 2000 Electronic Arts Inc.  All third party trademarks mentioned or displayed on this Site are the property of their respective owners. 
</textarea>				
				<!-- Paste Legal stuff here -->
				
				<br>
				<input type="image" src="/images_common/simgolf/images/iagree.gif" border="0" value="Login">
				<a href="/" target="_top"><img src="/images_common/simgolf/images/idisagree.gif" alt="I Disagree" border="0"></a>
				<a href="javascript:document.adult.reset()"><img src="/images_common/simgolf/images/clearform.gif" alt="Cancel" border="0"></a>

			</form>
			</table>
			<!-- End Table for registration Form -->
	</table>
	<!-- End Nested Table 1 -->
<!-- End Main Content -->

			</td>
			<td><img src="/shared/images/spacer.gif" alt="" width="1" height="400"></td> <!-- Needed for Mac Netscape <=4.7 to align the content to the top. -->
		</tr>
		</table>
		
		<p>
		<table cellspacing="0" cellpadding="0" border="0" width="763">
		<tr>
			<td width="183"></td>
			<td width="580" align="center">
				<a href="http://www.simcity.com" target="_blank"><img src="/shared/images/footer/simcitylogo.gif" alt="SimCity" hspace="5" vspace="0" border="0" width="97" height="33"></a>
				&nbsp;&nbsp;&nbsp;<a href="http://www.thesims.com" target="_blank"><img src="/shared/images/footer/thesims.gif" alt="The Sims" hspace="5" vspace="0" border="0" width="85" height="43"></a>
				&nbsp;&nbsp;&nbsp;<a href="http://www.simthemepark.com" target="_blank"><img src="/shared/images/footer/simthemepark.gif" alt="Sim Theme Park" hspace="5" vspace="0" border="0" width="85" height="29"></a>
				&nbsp;&nbsp;&nbsp;<a href="http://simcoaster.ea.com" target="_blank"><img src="/shared/images/footer/simcoaster.jpg" alt="Sim Coaster" hspace="5" vspace="0" border="0" width="93" height="30"></a>
			</td>
		</tr>
		<tr>
			<td width="183"></td>
			<td width="580" align="center" valign="middle">
				<a href="http://www.esrb.org/code" target="_blank"><img src="/shared/images/footer/RPint.gif" alt="" hspace="5" vspace="0" border="0" width="87" height="50"></a>
				&nbsp;&nbsp;&nbsp;<a href="http://www.ea.com/global/legal/privacy.jsp" target="_blank"><img src="/shared/images/footer/priv.jpg" alt="Privacy Policy" hspace="5" vspace="0" border="0" width="116" height="43"></a>
			</td>
		</tr>
		<tr>
			<td></td>
			<td align="center">			
			<!-- Begin Copyright [copyright.php] -->
			<a href="http://www.ea.com/global/legal/legalnotice.jsp" target="_blank"><span class="FinePrint">&copy 2002 Electronic Arts Inc. All rights reserved</span></a> &nbsp; 
			<a href="http://www.ea.com/global/legal/tos.jsp" target="_blank"><span class="FinePrint">Terms of Service</span></a> &nbsp; 
			<a href="http://www.ea.com/global/legal/privacy.jsp" target="_blank"><span class="FinePrint">Privacy Policy</span></a>			
			<!-- End Copyright -->
</td>
		</tr>
		</table>
		
		
		
		</body>
		</html>
		