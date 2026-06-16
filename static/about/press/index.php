
		<html>
		<head>
			<title>SimGolf: About: Press & Reviews</title> 
			<link rel="stylesheet" type="text/css" href="/mainstyle.css">
			<script language="javascript" type="text/javascript">
			// Global variable(s)
			var gbPreloadFlag = false;
			
			// Change navbar images.  (rollovers)
			function changeNavbarImages(xsImageName, xsSuffix) {
				var vsCurSection = "about";
				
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
			<a href="/news/register.php" ONMOUSEOVER="changeNavbarImages('register','over');" ONMOUSEOUT="changeNavbarImages('register','');" ONMOUSEUP="changeNavbarImages('register','');"><img src="/shared/images/navbar/register.gif" border="0" name="register" alt="Register" width="140" height="68"></a></td>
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
		
		<table width="764" border="0" cellspacing="0" cellpadding="0">
		<tr>
			<td width="163"><img src="/shared/images/spacer.gif" alt="" width="163" height="1"></td>
			<td width="600"><img src="/shared/images/spacer.gif" alt="" width="600" height="1"></td>
			<td width="1"><img src="/shared/images/spacer.gif" alt="" width="1" height="1"></td>
		</tr>
		<tr>
			<td valign="top" rowspan="2">
		
		<!-- Begin Navbar Section [navbar.php] -->

			<!-- HOME BUTTON -->
			<a href="/" ONMOUSEOVER="changeNavbarImages('home','over');"  onmouseout="changeNavbarImages('home','');"><img src="/shared/images/navbar/home.gif" border="0" name="home" alt="Home" width="145" height="66"></a><br>

			<!-- ABOUT BUTTON -->
			<a href="/about/" ONMOUSEOVER="changeNavbarImages('about','over');" onmouseout="changeNavbarImages('about','');"><img src="/shared/images/navbar/aboutdown.gif" border="0" name="about" alt="About" width="145" height="60"></a><br>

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
				<!-- Begin Banner Section -->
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
	<tr><td><img src="/about/press/images/pressheader_long.gif" alt="Press & Reviews" border=0></td></tr>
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
										<!-------------next item------------->	
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
											<td>
											<span class="ContentBox">
											
											<b>Sid Meier's SimGolf Reviews!</b><br>
											Don't take our word for it, the critics are having a great time with SimGolf!<br>
											
											<p><b><a href="http://gamespot.com/gamespot/features/all/gamespotting/022202/p8_01.html" target="_blank">GameSpot.com Newsletter</a></b> - "If SimGolf had some sort of tangible, vertebrate manifestation, I would marry it."</a></p>
											
											<p><b><a href="http://gamespot.com/gamespot/features/all/gamespotting/020802/p3_01.html" target="_blank">GameSpot.com Loves SimGolf</a></b> - "If you play computer games, or even if you don't, you should play SimGolf. If you develop, publish, or market computer games, you should play SimGolf. Here's why."</a></p>
											
											<p><b><a href="http://www.gamers.com/game/1071735" target="_blank">Gamers.com</a></b> - "Sid, you've done it again! (Thanks!)"</a></p>
											
											<p><b><a href="http://www.alloutgames.com/Reviews/simgolf.html" target="_blank">AllOutGames.com</a></b> - 94% - "It's an early candidate for game of the year."</p>
											
											<p><b><a href="http://www.sportplanet.com/features/reviews/simgolf/" target="_blank">GameSpy.com/SportPlanet.com</a></b> - 91 - "As a whole, SimGolf is a great game that never takes itself too seriously and provides hours of enjoyment."</p>
											
											<p><b><a href="http://www.game-over.net/reviews.php?id=695" target="_blank">Game-Over.net</a></b> -	90% - Gamers Choice Award - "The design in this game is nothing short of an exercise of a craft, perfected by two of the most innovative and creative visionaries in the industry."</p>
											
											<p><b><a href="http://www.adrenalinevault.com/reviews/review_temp.asp?game=simgolf" target="_blank">AdrenalineVault.com</a></b> - 4 of 5 - "The fact that its gameplay fits snugly into the difficult to achieve "simple-but-deep" category practically qualifies SimGolf as a barbiturate along the lines of Tetris."</p>
											
											<p><b><a href="http://gamepen.ugo.com/Gamepen/Review.asp?itemid=3935" target="_blank">UGO.com</a></b> - 4 out of 5  - "Bottom line: this is a great game that shouldn't be missed by any hardcore gaming fan."</p>
											
											<p><b><a href="http://www.techtv.com/extendedplay/reviews/story/0,24330,3370695,00.html" target="_blank">TechTV.com</a></b> - 4 of 5 - "Sid Meier has done it again."</p>
											
											<p><b><a href="http://www.gamerstemple.com/games/000083/000083r01.asp" target="_blank">GamersTemple.com</a></b> - 87% - "It has the magical ability to make hours melt away in gaming bliss..."</p>

											<p><b><a href="http://gamespot.com/gamespot/filters/products/media/0,11100,480860,00.html" target="_blank">GameSpot.com</a></b> - Video Review Of Gameplay</a></p>
											
											<p><b><a href="http://www.gamezone.com/gzreviews/r18674.htm" target="_blank">GameZone.com</a></b> - 8.7 - "...full of the joy of the game..."</p>
											
											<p><b><a href="http://pc.ign.com/articles/166/166392p1.html" target="_blank">IGN-PC.com</a></b> - "...so sophisticated and so addictive..."</p>
																			
											<p><b><a href="http://www.shacknews.com/reviews/review.x?p=pc&r=1&game_name=Sid+Meier%27s+SimGolf&gid=362&id=689" target="_blank">ShackNews.com</a></b> - "If you don't like sim type games or golf games, do NOT let that turn you away from this awesome title."</p>
											
											<p><b><a href="http://www.shacknews.com/reviews/review.x?p=pc&r=1&game_name=Sid+Meier%27s+SimGolf&gid=362&id=694" target="_blank">ShackNews.com</a></b> - "Buy this game. It's money well spent."</p>
											
											<p><b><a href="http://www.shacknews.com/reviews/review.x?p=pc&r=1&game_name=Sid+Meier%27s+SimGolf&gid=362&id=690" target="_blank">ShackNews.com</a></b> - "It has that absolutely addictive quality that the great games have..."</p>										
											
											<p>&nbsp;</p>
											</span>
											</td>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
										</tr>
										<!-------------next item------------->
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
				<a href="http://www.esrb.com" target="_blank"><img src="/shared/images/footer/esrbe.gif" hspace="5" vspace="0" border="0" width="48" height="68" alt="Comic Mischief, Gambling"></a>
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
		
		<script language="JavaScript1.1" src="/images_common/bannerad_2of2.js"></script>
		</body>
		</html>
		