
		<html>
		<head>
			<title>SimGolf: SimGolf Ships</title> 
			<link rel="stylesheet" type="text/css" href="/mainstyle.css">
			<script language="javascript" type="text/javascript">
				
				// Global variable(s)
				var gbPreloadFlag = false;
				
				// Change navbar images.  (rollovers)
				function changeNavbarImages(xsImageName, xsSuffix) {
					var vsCurSection = "news";
					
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
				<script language="JavaScript1.1">
				<!--
				adSetBucketMN ('93017887');
				adSetTarget("_new");
				htmlAdWH('93017887', '468', '60');
				//-->
				</script>
				<noscript>
				
				</noscript>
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
		
<table border=0 cellpadding=0 cellspacing=0>
	<tr><td><img src="/home/images/fansiteheader_long.gif" alt="Fansites" border=0></td></tr>
	<tr>
		<td>
			<table bgcolor="#004d24" width=570 border=0 cellpadding=0 cellspacing=0> <!-- Begin outer table that makes the border -->
				<tr>
					<td align="center" valign="middle">
						<table bgcolor="#FFFEE6" width=568 border=0 cellpadding=0 cellspacing=0> <!-- Begin the inner table that makes the border && holds the left-hand content -->
							<tr>
								<td><img src="/shared/images/spacer.gif" alt="" width=10 height=1></td>
								<td>
									<table border=0 cellpadding=0 cellspacing=0>
										<tr><td><img src="/shared/images/spacer.gif" alt="" width=1 height=5></td></tr>										
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
											<td><span class="ContentBoxHeader"><b>This is only a partial listing of the fansites that users have created. There are fansites all over the world. The more fansites you visit, the more you will find! The list below will help you get familiar with the SimGolf fansite community.</b></span></td>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
										</tr>
										<!-------------next item------------->
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
											<td><br><span class="ContentBox">Site Name:<a href="http://simgolf.stuff.co.za/" target="_blank">SimGolf Stuff</a><br>
											</span></td>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
										</tr>
										<!-------------next item------------->
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
											<td><br><span class="ContentBox">Site Name:<a href="http://www.lanpartymanager.com/categories.php?op=newindex&catid=1" target="_blank">Lan Party Manager</a><br>
											</span></td>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
										</tr>
										<!-------------next item------------->
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
											<td><br><span class="ContentBox">Site Name:<a href="http://jztemple.tripod.com/backswing/" target="_blank">Backswing - A SimGolf Fan Site</a><br>
											</span></td>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
										</tr>
										<!-------------next item------------->
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
											<td><br><span class="ContentBox">Site Name:<a href="http://pub31.ezboard.com/bsimgolf" target="_blank">Sid Meier's Sim Golf discussion board</a><br>
											</span></td>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
										</tr>
										<!-------------next item------------->
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
											<td><br><span class="ContentBox">Site Name:<a href="http://cafe40.daum.net/PlanetSimGolf" target="_blank">Korean SimGolf Fansite</a><br>
											</span></td>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
										</tr>
										<!-------------next item------------->
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
											<td><br><span class="ContentBox">Site Name:<a href="http://www.24hrsimshop.com/simgolfshop/" target="_blank">Sid Meier's Sim Golf Shop</a><br>
											</span></td>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
										</tr>
										<!-------------next item------------->
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
											<td><br><span class="ContentBox">Site Name:<a href="http://www.simgolfer.co.uk/" target="_blank">Sid Meier's Sim Golf Unofficial UK Fansite</a><br>
											</span></td>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
										</tr>
										<!-------------next item------------->
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
											<td><br><span class="ContentBox">Site Name:<a href="http://sngaming.com/games/simgolf/" target="_blank">Sim Network Gaming</a><br>
											</span></td>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
										</tr>
										<!-------------next item------------->
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
											<td><br><span class="ContentBox">Site Name:<a href="http://proadam.b0x.com/index.htm" target="_blank">The Super Crazy Sim</a><br>
											</span></td>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
										</tr>
										<!-------------next item------------->
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
											<td><br><span class="ContentBox">Site Name:<a href="http://the19thhole.gamesite.at/" target="_blank">The 19th Hole</a><br>
											</span></td>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
										</tr>
										<!-------------next item------------->
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
											<td><br><span class="ContentBox">Site Name:<a href="http://www.simgolf.7p.com/" target="_blank">SimGolf.7P.com</a><br>
											</span></td>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
										</tr>
										<!-------------next item------------->
										</td></tr>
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
		