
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
		
<table border=0 cellpadding=0 cellspacing=0>
	<tr><td><img src="images/helpheader_long.gif" alt="Help" border=0></td></tr>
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
									<tr>
										<td><img src="/shared/images/spacer.gif" alt="" width=1 height=5></td>
									</tr>
									<tr>
										<td><span class="ContentBoxHeader">Tips on the Layout and Design of Your Course</span>
										<P><b>IMPORTANT: Make sure that you have a pathway connecting each club facility with the clubhouse!</b><br>
										Club facilities - the snack bar, pro shop, driving range, etc. - must be connected to the clubhouse by a pathway. The path can be as long and devious as all get-out, but if there is no connection your facility will not operate, your golfers will be disgruntled and you won't get any cash. (Note that you do not have to link home sites to the clubhouse.)
										<P><b>Place the tee of a hole near to the green of the previous hole.</b><br>
										You don't want your golfers to have to travel a long distance between holes. It irritates them and they might decide to leave the course before completing your course. This can cost you valuable green fees. If possible, place the tee of the next hole near the green of the previous one. Note that golfers will play the course in the order that you built it; however you can change the order of play at the Routing Map.
										<P><b>If possible, place two tees near to each other.</b><br>
										If you set up your course with tees near to each other, you may be able to place marshals and rangers so that they will cover both areas. This can save you a bundle.
										<P><b>Give your golfers a place to sit down.</b><br>
										Your golfers will get tired after a few rounds of play. If they don't have somewhere to rest, they'll head on home to their Sim-easy-chair and watch Sim-reality TV. Make sure that you place benches around your course.
										<p><b>Avoid building steep slopes in trafficked areas.</b><br>
										Sim-golfers hate walking up hills. If you've got hills on your course, run your paths around rather than over them. If the golfers must ascend the hill, build a bridge from the bottom of the hill to the top. The bridge will be less steep than a path would be, anyway. 
										<p><b>Put pretty and/or cool stuff near to difficult holes. </b><br>
										It's important to keep your golfers happy. If you've got a particularly nasty hole, say with a huge water hazard, a narrow dogleg fairway, and a tiny green sloped heavily towards the world's deepest sand trap; your less-accomplished golfers may become somewhat irate (if not pig-biting mad). Giving them something attractive to look at will help to take their minds off their woes. 
										<p><b>Build a golf cart garage as soon as you can</b><br>
										Golf carts speed up play dramatically. You should build one as soon as you are allowed to. It will pay for itself in an extremely short time.
										<p><a href="index.php">HOME</a></p>																																				
										</td>
									</tr>
								<tr>
									<td><img src="/shared/images/spacer.gif" alt="" width=1 height=5></td></tr>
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
		