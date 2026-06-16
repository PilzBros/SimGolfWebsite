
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
	<tr><td><img src="/home/images/newsheader_long.gif" alt="News" border=0></td></tr>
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
										<tr><td><span class="ContentBoxHeader"><div align="center">EA ships Sid Meier's SimGolf</div></span>
										<P><span class="ContentBoxFooter"><div align="center">The new PC title from legendary game designer Sid Meier and Maxis<br>lets players build their very own golf resort empire</div></span>
										<span class="ContentBox">
										<p>REDWOOD CITY, Calif., January 23, 2002 - Electronic Arts (Nasdaq: ERTS) today announced the release of <i>Sid Meier's SimGolf™</i>.  From legendary game designer Sid Meier, and his team at Firaxis Games, and Maxis™, the creators of the hit PC games <i>The Sims™</i> and <i>SimCity™</i>, Sid Meier's SimGolf puts players in charge of their very own golf resorts. As course designer, CEO and resident pro, players are challenged to grow a business from a small, public pitch-and-putt to a global network of five-star resorts.
										<p>"I'm thrilled with <i>SimGolf</i>. In all my years of making games, <i>SimGolf</i> has been the most fun to create," said Sid Meier, Chairman and Director of Creative Development at Firaxis Games and creator of such PC hits as <i>Railroad Tycoon</i>, <i>Sid Meier's Civilization</i> and <i>Sid Meier's Gettysburg!</i> "In <i>SimGolf</i> we allow players to create their own paths and to choose their own style of play. You can build an endless variety of courses, customize your golfers, create a world class pro, play your course and hold tournaments at your resort. The fun goes on and on! We hope gamers around the world will have as much fun playing <i>SimGolf</i> as we did making it."  
										<p>Create the world's most beautiful, challenging and outrageous golf courses in environments that include sunny desert, lush tropics, scenic woodlands, and historic Scottish links. Players can build the course of their dreams by constructing rolling fairways, challenging greens, strategically placed water hazards and annoying sand traps.  
										<p>Everything from ball washers and pro shops to luxury hotels and casinos are available for resort development. Players can choose from over a dozen different landmarks to further personalize the grounds. As the resort facilities are upgraded and enhanced, guests are happier on the course and celebrities are enticed to buy homes at the resort.
										<p>Once the course is designed, players can create their own SimGolf pro and play a round. All SimGolfers are fully customizable, with an array of outfits and a variety of personality types to choose from. Players also have the ability to dabble in the personal lives of their members with fully customizable dialogue. Listen to their sagas unfold as they birdie, par and bogey over eighteen holes. The outcome of the guests' individual stories depends greatly on the success of the individual hole and course.
										<p>Play the course and fine-tune the skills of the golf professional to help him or her become the leader of the SimGolf Association (SGA). Players can then host and play in major tournaments for big cash prizes that can be used to upgrade their resort conglomerate. 
										<p>The ability to share courses and stories with other <i>SimGolf</i> players from around the world is available at http://simgolf.ea.com. From ground breaking to par breaking, the ultimate golf fantasies are in your hands with <i>Sid Meier's SimGolf</i>. 
										<p><i>Sid Meier's SimGolf</i> requires Windows® 95 or greater and a 300 MHz Intel Pentium II or an AMD K6-2 processor or greater, a 8 MB video card with DirectX 8.0 compatible driver and a DirectX 8.0 compatible sound card. <i>Sid Meier's SimGolf</i> is available in stores now for a suggested retail price of US $39.99 or by direct order from the EA StoreSM at <a href="http://www.ea.com" target="_blank">http://www.ea.com</a> or by calling 877-EA GAMES (1- 877- 324-2637).  It carries an ESRB rating of "E" for everyone. 
										<p>Firaxis Games is headquartered in Hunt Valley, Maryland. As Firaxis' Chairman and Director of Creative Development, Sid Meier has been honored with virtually every major award in the gaming industry and in 1999 and was the second person ever to be inducted into the Academy of Interactive Arts and Science's Hall of Fame. For more information about Firaxis visit <a href="http://www.firaxis.com" target="_blank">http://www.firaxis.com</a>.
										<p>Maxis, based in Walnut Creek, California, is EA's game development studio best known for <i>The Sims</i> and <i>SimCity</i> line of games. <i>The Sims</i> has sold over 5 million copies worldwide and was North America's top selling PC game of 2000 and 2001.
										<p>Electronic Arts, headquartered in Redwood City, California, is the world's leading interactive entertainment software company. Founded in 1982, Electronic Arts posted revenues of more than $1.3 billion for fiscal 2001. The company develops, publishes and distributes software worldwide for personal computers and video game systems.  Electronic Arts markets its products under four brand names: EA SPORTS™, EA SPORTS BIG™, EA GAMES™ and EA.COMSM.  More information about EA's products and full text of press releases can be found on the Internet at http://www.info.ea.com.
										<p>Electronic Arts,  EA SPORTS, EA SPORTS BIG, EA GAMES, The Sims, SimCity, SimGolf, and Maxis are trademarks or  registered trademarks of Electronic Arts Inc. in  the U.S. and/or other countries.  EA.COM is a service mark of EA.com Inc.  All other trademarks are the property of their respective owners.
										</span>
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
		