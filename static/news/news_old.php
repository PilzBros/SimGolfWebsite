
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
										<!-------------next item------------->
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
											<td><br><span class="ContentBoxHeader">2.13.02</span><br>
											<span class="ContentBox"><b>GameSpot.com Loves SimGolf!</b><br>
											"If you play computer games, or even if you don't, you should play SimGolf. If you develop, publish, or market computer games, you should play SimGolf. Here's why."<br>
											<a href="http://gamespot.com/gamespot/features/all/gamespotting/020802/p3_01.html" target="_blank">Go To GameSpot.com</a><br>
											</span></td>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
										</tr>	
										<!-------------next item------------->
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
											<td><br><span class="ContentBoxHeader">2.13.02</span><br>
											<span class="ContentBox"><b>Great Sid Meier's SimGolf Reviews!</b><br>
											More great reviews of Sid Meier's SimGolf.<br>
											<b>GameSpy.com/SportPlanet.com</b><br>
											<a href="http://www.sportplanet.com/features/reviews/simgolf/" target="_blank">91 - "As a whole, SimGolf is a great game that never takes itself too seriously and provides hours of enjoyment."</a><br>
											<b>Game-Over.net</b><br>
											<a href="http://www.game-over.net/reviews.php?id=695" target="_blank">90% - Gamers Choice Award - "The design in this game is nothing short of an exercise of a craft, perfected by two of the most innovative and creative visionaries in the industry."</a><br>
											<b>FullyCentral.com</b><br>																	
											<a href="http://www.fullycentral.com/fullygames/simgolf.html" target="_blank">80% - "Golf Spoils a good walk, Sim Golf makes a good game"</a><br>
											<b>TechTV.com</b><br>
											<a href="http://www.techtv.com/extendedplay/reviews/story/0,24330,3370695,00.html" target="_blank">4 of 5 - "Sid Meier has done it again."</a><br>
											<b>GamingGroove.com</b><br>
											<a href="http://www.gaminggroove.com/preview.cfm?id=12" target="_blank">Whoop Ass! - "It’s loads of fun for all age groups..."</a><br>
											<b>Gaming-Age.com</b><br>
											<a href="http://www.gaminggroove.com/preview.cfm?id=12" target="_blank">B+ - "Sid Meier’s SimGolf is a great sim."</a><br>
											</span></td>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
										</tr>												
										<!-------------next item------------->
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
											<td><br><span class="ContentBoxHeader">2.13.02</span><br>
											<span class="ContentBox"><b>Sid Meier Chat Transcripts</b><br>
											In case you missed the chat event with Sid Meier, you can read the transcripts here.<br>
											<a href="/news/news_chat.php">Read Chat Transcripts</a><br>
											</span></td>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
										</tr>	
										<!-------------next item------------->	
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
											<td><br><span class="ContentBoxHeader">2.13.02</span><br>
											<span class="ContentBox"><b>More Sid Meier's SimGolf Reviews!</b><br>
											Seems like critics are having a good time with SimGolf!<br>
											<b>GamersTemple.com</b><br>
											<a href="http://www.gamerstemple.com/games/000083/000083r01.asp" target="_blank">87% - "It has the magical ability to make hours melt away in gaming bliss..."</a><br>
											<b>GameZone.com</b><br>
											<a href="http://www.gamezone.com/gzreviews/r18674.htm" target="_blank">8.7 - "...full of the joy of the game..."</a><br>
											<b>GamesSpot.com</b><br>
											<a href="http://gamespot.com/gamespot/filters/products/media/0,11100,480860,00.html" target="_blank">Video Review Of Gameplay</a><br>
											</span></td>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
										</tr>												
										<!-------------next item------------->
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
											<td><br><span class="ContentBoxHeader">2.6.02</span><br>
											<span class="ContentBox"><b>More Sid Meier's SimGolf Reviews!</b><br>
											Seems like critics are having a good time with SimGolf!<br>
											<b>GamersTemple.com</b><br>
											<a href="http://www.gamerstemple.com/games/000083/000083r01.asp" target="_blank">87% - "It has the magical ability to make hours melt away in gaming bliss..."</a><br>
											<b>GameZone.com</b><br>
											<a href="http://www.gamezone.com/gzreviews/r18674.htm" target="_blank">8.7 - "...full of the joy of the game..."</a><br>
											<b>GamesSpot.com</b><br>
											<a href="http://gamespot.com/gamespot/filters/products/media/0,11100,480860,00.html" target="_blank">Video Review Of Gameplay</a><br>
											</span></td>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
										</tr>														
										<!-------------next item------------->
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
											<td><br><span class="ContentBoxHeader">1.30.02</span><br>
											<span class="ContentBox"><b>New Sid Meier's SimGolf Patch</b><br>
											The patch contains a version of the SimGolf executable which enables SimGolf Web-Exchange support for championship courses, and resolves an issue with occasional crashes for tournaments.<br>
											<a href="../help/">Go To Help</a></span></td>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
										</tr>
										<!-------------next item------------->
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
											<td><br><span class="ContentBoxHeader">1.30.02</span><br>
											<span class="ContentBox"><b>Sid Meier's SimGolf Reviews!</b><br>
											The reviews of Sid Meier's SimGolf are pouring in!  Here are some to get you started!<br>
											<b>All Out Games</b><br>
											<a href="http://www.alloutgames.com/Reviews/simgolf.html" target="_blank">94% - "It's an early candidate for game of the year."</a><br>
											<b>GameSpot</b><br>
											<a href="http://gamespot.com/gamespot/stories/reviews/0,10867,2843958,00.html" target="_blank">8.8 - "...colorful, fun, funny, and addictive..."</a><br>
											<b>IGN-PC</b><br>
											<a href="http://pc.ign.com/reviews/16392.html?4435.30.0" target="_blank">"...so sophisticated and so addictive..."</a><br>
											<b>UGO</b><br>
											<a href="http://gamepen.ugo.com/Gamepen/Review.asp?itemid=3935" target="_blank">4 out of 5 stars - "Bottom line: this is a great game that shouldn’t be missed by any hardcore gaming fan."</a><br>
											<b>ShackNews</b><br>
											<a href="http://www.shacknews.com/reviews/review.x?p=pc&r=1&game_name=Sid+Meier%27s+SimGolf&gid=362&id=689" target="_blank">"If you don't like sim type games or golf games, do NOT let that turn you away from this awesome title."</a><br>
											<b>ShackNews</b><br>
											<a href="http://www.shacknews.com/reviews/review.x?p=pc&r=1&game_name=Sid+Meier%27s+SimGolf&gid=362&id=694" target="_blank">"Buy this game. It's money well spent."</a><br>
											<b>ShackNews</b><br>
											<a href="http://www.shacknews.com/reviews/review.x?p=pc&r=1&game_name=Sid+Meier%27s+SimGolf&gid=362&id=690" target="_blank">"It has that absolutely addictive quality that the great games have..."</a><br>
											</span></td>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
										</tr>
										<!-------------next item------------->
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
											<td><br><span class="ContentBoxHeader">1.30.02</span><br>
											<span class="ContentBox"><b>Fansites!</b><br>
											Fansites are starting to pop up all over the internet, check them out in the fansites area!<br>
											<a href="news/fansites.php">Go To Fansites</a></span></td>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
										</tr>
										<!-------------next item------------->
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
											<td><br><span class="ContentBoxHeader">1.30.02</span><br>
											<span class="ContentBox"><b>Interview With Sid Meier</b><br>
											Here is a quick interview with Sid Meier on EA.com where he chats about SimGolf and working with Will Wright.<br>
											<a href="http://www.ea.com/eagames/editorial/simgolf_meier.jsp" tareget="_blank">Go To EA.com</a></span></td>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
										</tr>
										<!-------------next item------------->
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
											<td><br><span class="ContentBox"><b>Old News</b><br>
											<a href="../news/news_old.php">To see all previous news items, click here</a></span></td>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
										</tr>	
										<!-------------next item------------->								
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
											<td><br><span class="ContentBoxHeader">1.29.02</span><br>
											<span class="ContentBox"><b>New Sid Meier's SimGolf Website Launched!</b><br>
											We hope you enjoy the new look and feel of the SimGolf.EA.com website. The Story Exchange and the Course Exchange will open on very soon, so get your stories and courses ready to upload so you can share them with the world! You can also register your copy of Sid Meier's SimGolf in the Registration area, which will give you access to chat, the BBS, and all downloads. So please take a moment to register and when you're done, you can enjoy all of the features our new site has to offer.<br>
											<a href="../news/news_simgolfships.php">Read Press Release</a></span></td>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
										</tr>
										<!-------------next item------------->
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
											<td><br><span class="ContentBoxHeader">1.22.02</span><br>
											<span class="ContentBox"><b>EA Ships Sid Meier's SimGolf</b><br>
											The new PC title from legendary game designer Sid Meier and Maxis lets players build their very own golf resort empire.<br>
											<a href="../news/news_simgolfships.php">Read Press Release</a></span></td>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
										</tr>
										<!-------------next item------------->
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
											<td><br><span class="ContentBoxHeader">1.22.02</span><br>
											<span class="ContentBox"><b>Sid Meier's SimGolf Review At Gamers.com</b><br>
											"Sid, you've done it again! (Thanks!)"<br>
											<a href="http://www.gamers.com/game/1071735" target="_blank">Go To Gamers.com</a></span></td>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
										</tr>
										<!-------------next item------------->
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
											<td><br><span class="ContentBoxHeader">1.22.02</span><br>
											<span class="ContentBox"><b>Penny-Arcade.com Already Addicted To SimGolf</b><br>
											Here is a great comic about Sid Meier's SimGolf.  Looks like the gang at Penny-Arcade.com is having a great time with the demo!<br>
											<a href="http://www.penny-arcade.com/view.php3?date=2002-01-18" target="_blank">Go To Penny-Arcade.com</a></span></td>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
										</tr>
										<!-------------next item------------->
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>																	
											<td><br><span class="ContentBoxHeader">10.4.01</span><br>
											<span class="ContentBox"><b>Interview With Sid Meier</b><br>
											Sid was recently interviewed by Apolyton about his goals for SimGolf, the future of gaming, and more! <br>
											<a href="http://apolyton.net/misc/interviews/simgolf_1sidmeier.shtml" target="_blank">Go To Apolyton.com</a></span></td>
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
		