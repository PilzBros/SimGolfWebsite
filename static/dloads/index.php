
		<html>
		<head>
			<title>SimGolf: Downloads</title> 
			<link rel="stylesheet" type="text/css" href="/mainstyle.css">
			<script language="javascript" type="text/javascript">
				
				// Global variable(s)
				var gbPreloadFlag = false;
				
				// Change navbar images.  (rollovers)
				function changeNavbarImages(xsImageName, xsSuffix) {
					var vsCurSection = "downloads";
					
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
			<a href="/registration/start.php" ONMOUSEOVER="changeNavbarImages('register','over');" ONMOUSEOUT="changeNavbarImages('register','');" ONMOUSEUP="changeNavbarImages('register','');"><img src="/shared/images/navbar/register.gif" border="0" name="register" alt="Register" width="140" height="68"></a></td>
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
			<a href="/dloads/" ONMOUSEOVER="changeNavbarImages('downloads','over');"  onmouseout="changeNavbarImages('downloads','');"><img src="/shared/images/navbar/downloadsdown.gif" border="0" name="downloads" alt="Downloads" width="145" height="75"></a><br>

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
		
	<!-- /////////// Begin top main CONTENT table //////////// -->
	<table border=0 cellpadding=0 cellspacing=0 width=585>
		<tr>	<!-- Begin spacing control row -->
			<td width="245"></td>	<!-- 1st Column -->
			<td width="20"></td>	<!-- 2nd Column -->
			<td width="320"></td>	<!-- 3rd Column -->
		</tr>
		<tr>
			<td align="center" valign="top"> <!-- Begin left-hand content block -->
			
				<table border=0 cellpadding=0 cellspacing=0>
					<tr><td><img src="/dloads/images/downloadsheader.gif" alt="Downloads" border=0></td></tr>
					<tr>
						<td>
							<table bgcolor="#004d24" width=245 border=0 cellpadding=0 cellspacing=0> <!-- Begin outer table that makes the border -->
								<tr>
									<td align="center" valign="middle">
										<table bgcolor="#FFFEE6" width=243 border=0 cellpadding=0 cellspacing=0> <!-- Begin the inner table that makes the border && holds the left-hand content -->
											
											<tr>
												<td><img src="/shared/images/spacer.gif" alt="" width=10 height=1></td>
												<td>
													<table border=0 cellpadding=0 cellspacing=0>
														<tr><td><img src="/shared/images/spacer.gif" alt="" width=1 height=5></td></tr>
														<tr><td><span class="ContentBox">Get your SimGolf Sims Theme and SquidSlide wallpaper right here!. Available in 3 delicious sizes.<br>
														<a href="/downloads/getfile_pri.php?filename=The_Sims_Theme.zip">The Sims Theme - 226Kb</a><br>
														<a href="SquidSlide_800x600.zip">SquidSlide 800x600 - 652Kb</a><br>
														<a href="SquidSlide_1024x768.zip">SquidSlide 1024x768 - 1.0Mb</a><br>
														<a href="SquidSlide_1280x960.zip">SquidSlide 1280x960.zip - 1.36Mb</a></span></td></tr>
														<tr><td><img src="/shared/images/spacer.gif" alt="" width=1 height=5></td></tr>
													</table>
												</td>
												<td><img src="/shared/images/spacer.gif" alt="" width=10 height=1></td>
											</tr>
													
										</table> <!-- End the inner table that makes the border -->
									</td>
								</tr>
								<tr><td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td></tr> <!-- This forms the bottom edge of the colored border -->
							</table> <!-- End the outer table that makes the border -->
						</td>
					</tr>
				</table>
			</td> <!-- End left-hand content block -->
			
			<td align="center"><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>
			
			<td align="center" valign="top"> <!-- Begin right-hand content block -->
			
				<table border=0 cellpadding=0 cellspacing=0>
					<tr><td><img src="/dloads/images/updatesheader.gif" alt="Updates" border=0></td></tr>
					<tr>
						<td>
							<table bgcolor="#004d24" width=320 border=0 cellpadding=0 cellspacing=0> <!-- Begin outer table that makes the border -->
								<tr>
									<td align="center" valign="middle">
										<table bgcolor="#FFFEE6" width=318 border=0 cellpadding=0 cellspacing=0> <!-- Begin the inner table that makes the border && holds the left-hand content -->
											
												<tr>
													<td><img src="/shared/images/spacer.gif" alt="" width=10 height=5></td>
													<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>
													<td><img src="/shared/images/spacer.gif" alt="" width=10 height=1></td>
												</tr>
												<tr>
													<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>
													<td valign="top"><img src="/dloads/images/updatesmini.gif" align="right" alt="" border=0><span class="ContentBoxHeader">SimGolf Patch v1.03</span><br>
													This patch has many fixes and changes, please review the <a href="../help/patch2.php">complete list on this site</a> or in the README.txt file.<br>
													<a href="SimGolf_Patch_v103.exe">Download The SimGolf Patch v1.03 - 1.60Mb</a></span></td>
													<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>
												</tr>
												<tr>
													<td><img src="/shared/images/spacer.gif" alt="" width=10 height=5></td>
													<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>
													<td><img src="/shared/images/spacer.gif" alt="" width=10 height=1></td>
												</tr>
										</table> <!-- End the inner table that makes the border -->
									</td>
								</tr>
								<tr><td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td></tr> <!-- This forms the bottom edge of the colored border -->
							</table> <!-- End the outer table that makes the border -->
						</td>
					</tr>
				</table>
						
			</td> <!-- End right-hand content block -->
		</tr>
	</table> <!-- ////////// End top main CONTENT table ////////// -->
	
	<!-- /////////////////////////////////////////////////////////////////////// -->
	
	<!-- /////////// Begin bottom main CONTENT table //////////// -->
	<table border=0 cellpadding=0 cellspacing=0 width=585>
		<tr>	<!-- Begin spacing control row -->
			<td><img src="/shared/images/spacer.gif" alt="" width=185 height=10></td>	<!-- 1st Column -->
			<td><img src="/shared/images/spacer.gif" alt="" width=15 height=1></td>	<!-- 2nd Column -->
			<td><img src="/shared/images/spacer.gif" alt="" width=185 height=1></td>	<!-- 3rd Column -->
			<td><img src="/shared/images/spacer.gif" alt="" width=15 height=1></td>	<!-- 4th Column -->
			<td><img src="/shared/images/spacer.gif" alt="" width=185 height=1></td>	<!-- 5th Column -->
		</tr>
		<tr>
			<td align="center" valign="top"> <!-- Begin right content block -->
			
				<table border=0 cellpadding=0 cellspacing=0>
					<tr>
						<td>
							<table border=0 cellpadding=0 cellspacing=0>
								<tr><td><img src="/dloads/images/demoheader.gif" alt="Demo" border=0></td></tr>
								<tr>
									<td>
										<table bgcolor="#004d24" width=185 border=0 cellpadding=0 cellspacing=0> <!-- Begin outer table that makes the border -->
											<tr>
												<td align="center" valign="middle">
													<table bgcolor="#FFFEE6" width=183 border=0 cellpadding=0 cellspacing=0> <!-- Begin the inner table that makes the border && holds the left-hand content -->
														
														<tr>
															<td><img src="/shared/images/spacer.gif" alt="" width=10 height=1></td>
															<td>
																<table border=0 cellpadding=0 cellspacing=0>
																	<tr><td><img src="/shared/images/spacer.gif" alt="" width=1 height=5></td></tr>
																	<tr><td><span class="ContentBox">Download the 3 hole demo of Sid Meier's SimGolf or the Sid Meier's SimGolf Fan Site Kit.<br>
																	<a href="../dloads/SimGolfDemo.exe"">Download Sid Meier's SimGolf Demo - 39.2Mb</a><br>
																	<a href="../dloads/SimGolfFansiteKit.zip">Download Sid Meier's SimGolf Fansite Kit - 392Kb</a><br>
																	</span></td></tr>
																	<tr><td><img src="/shared/images/spacer.gif" alt="" width=1 height=5></td></tr>
																</table>
															</td>
															<td><img src="/shared/images/spacer.gif" alt="" width=10 height=1></td>
														</tr>
																
													</table> <!-- End the inner table that makes the border -->
												</td>
											</tr>
											<tr><td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td></tr> <!-- This forms the bottom edge of the colored border -->
										</table> <!-- End the outer table that makes the border -->
									</td>
								</tr>
							</table>
						</td>
					</tr>
				</table>
			</td> <!-- End right content block -->
			
			<td align="center"><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>
			
			<td align="center" valign="top"> <!-- Begin middle content block -->
			
				<table border=0 cellpadding=0 cellspacing=0>
					<tr>
						<td>
							<table border=0 cellpadding=0 cellspacing=0>
								<tr><td><img src="/dloads/images/coursesheader.gif" alt="Courses" border=0></td></tr>
								<tr>
									<td>
										<table bgcolor="#004d24" width=185 border=0 cellpadding=0 cellspacing=0> <!-- Begin outer table that makes the border -->
											<tr>
												<td align="center" valign="middle">
													<table bgcolor="#FFFEE6" width=183 border=0 cellpadding=0 cellspacing=0> <!-- Begin the inner table that makes the border && holds the left-hand content -->
														
														<tr>
															<td><img src="/shared/images/spacer.gif" alt="" width=10 height=1></td>
															<td>
																<table border=0 cellpadding=0 cellspacing=0>
																	<tr><td><img src="/shared/images/spacer.gif" alt="" width=1 height=5></td></tr>
																	<tr><td><span class="ContentBox">Check out some cool Firaxis created courses, theme paks and golfers plus more coming soon!<br>
																	<a href="/downloads/getfile_pri.php?filename=Grand_Slam_Links.cse">Grand Slam Links - 94Kb</a><br>
																	<a href="/downloads/getfile_pri.php?filename=Hunt_Valley.cse">Hunt Valley - 94Kb</a><br>
																	<a href="/downloads/getfile_pri.php?filename=Island_Palms_GC.cse">Island Palms GC - 94Kb</a><br>
																	<a href="/downloads/getfile_pri.php?filename=Pleasantville_Links.cse">Pleasantville Links - 94Kb</a><br>
																	</span></td></tr>
																	<tr><td><img src="/shared/images/spacer.gif" alt="" width=1 height=5></td></tr>
																</table>
															</td>
															<td><img src="/shared/images/spacer.gif" alt="" width=10 height=1></td>
														</tr>
																
													</table> 
													<!-- End the inner table that makes the border -->
												</td>
											</tr>
											<tr><td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td></tr> <!-- This forms the bottom edge of the colored border -->
										</table> <!-- End the outer table that makes the border -->
									</td>
								</tr>
							</table>
						</td>
					</tr>
				</table>
			</td> <!-- End middle content block -->
			<td align="center"><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>
			
			<td align="center" valign="top"> <!-- Begin left-hand content block -->
			
				<table border=0 cellpadding=0 cellspacing=0>
					<tr><td><img src="/dloads/images/golfersheader.gif" alt="Golfers" border=0></td></tr>
					<tr>
						<td>
							<table bgcolor="#004d24" width=185 border=0 cellpadding=0 cellspacing=0> <!-- Begin outer table that makes the border -->
								<tr>
									<td align="center" valign="middle">
										<table bgcolor="#FFFEE6" width=183 border=0 cellpadding=0 cellspacing=0> <!-- Begin the inner table that makes the border && holds the left-hand content -->
											
											<tr>
												<td><img src="/shared/images/spacer.gif" alt="" width=10 height=1></td>
												<td>
													<table border=0 cellpadding=0 cellspacing=0>
														<tr><td><img src="/shared/images/spacer.gif" alt="" width=1 height=5></td></tr>
														<tr>
															<td>
														<span class="ContentBoxHeader">Ace Golfer</span><br><span class="ContentBox">This Ace golfer can handle any course you can build  Download him now to see how he does on your latest course!<br>
														<a href="/downloads/getfile_pri.php?filename=Ace.pro">Download Ace Golfer (24 Kb)</a></span>
															</td>
														</tr>
														<tr><td><img src="/shared/images/spacer.gif" alt="" width=1 height=5></td></tr>
													</table>
												</td>
												<td><img src="/shared/images/spacer.gif" alt="" width=10 height=1></td>
											</tr>
													
										</table> <!-- End the inner table that makes the border -->
									</td>
								</tr>
								<tr><td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td></tr> <!-- This forms the bottom edge of the colored border -->
							</table> <!-- End the outer table that makes the border -->
						</td>
					</tr>
				</table>
			</td> <!-- End left-hand content block -->
		<td align="center"><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>
	</tr>
</table>
<table border=0 cellpadding=0 cellspacing=0 width=585>
	 <tr>
		<td>
			<p>&nbsp;</p>
		</td>
	</tr>
	<tr>
		<td>
			<p><span class="FinePrint"><b>To access downloaded Themes: extract them to their default folder (typically done by selecting a 'use orginal folders' option in the zip tool that you use to extract them with).  Then place the newly created directory into the 'Themes' folder of your SimGolf installation.  You may then activate the theme in the game via the 'Activate Theme' option of the main game menu.</b></span></p>
		</td>
	</tr>
	<tr>
		<td>
			<p>&nbsp;</p>
		</td>
	</tr>
	<tr>
		<td>
			<p><span class="FinePrint"><b>Download these course and character files and place them in the "\Themes\Championship" folder located in the install path for SimGolf.  To play using these course files and characters, you will need to select the "Championship" mode from the main menu and select the course and/or character when prompted to do so.</b></span></p>
		</td>
	</tr>
	<tr>
		<td>
			<img src="/shared/images/spacer.gif" alt="" width=1 height=10>
		</td>
	</tr>
	<tr>
		<td>
			<span class="FinePrint">All downloads on this page and/or otherwise available through SimGolf.com are copyright ©2002 by Electronic Arts Inc. These downloads may not be redistributed without the express prior written permission of Electronic Arts Inc. </span>
		</td>
	</tr>
</table>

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
		