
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
											<td><p><b>Transcripts From Chat Event With Sid Meier - 2.12.02</b></p>															
											maxisfetterman  presents the speaker with question #21 from k_kay:
											<p><b>What is your favorite thing about SimGolf?</b></p>
										maxissid says, Gee, that's a tough one. Could it be building a course, 
										playing the course, or making my own wacky golfers...<br>
										maxissid says, I think I most enjoy tuning my holes and watching the golfers 
										play.<br>
										maxisfetterman  presents the speaker with question #25 from number1golfpro:<br>
											<p><b>What was the biggist challange for you in desingning this game?</b></p>
										maxissid says, I really took a while to figure out what the game was 
										about....<br>
										maxissid says, it started of as a game about course design, then as we 
										added...<br>
										maxissid says, the golfers we realized that it would be a lot of fun to 
										customize them,...<br>
										maxissid says, finally once you could build a cool course, we realized that 
										we had to let you play the...<br>
										maxissid says, course as well.  So the game basically evolved as we kept 
										playing it.<br>
										maxisfetterman  presents the speaker with question #37 from _wayc_:<br>
											<p><b>Why did you chose to make a game about golfing?</b></p>
										maxissid says, I'm always looking for ideas or approaches that haven't 
										really been done...<br>
										maxissid says, before. I got the idea for golf course design out of a 
										magazine.  What really convinced me...<br>
										maxissid says, to make the game was how mesmerizing it was to watch the 
										golfers play...<br>
										maxissid says, a course that I had designed, even in the first prototypes 
										this was fun.<br>
										maxisfetterman  presents the speaker with question #29 from number1golfpro:<br>
											<p><b>How is your feeling of the popularity of the game, do you think a lot of 
										people will discover and like the game?</b></p>
										maxissid says, That is hard to say.  It's a pretty hard concept to explain 
										to someone who hasn't played the game.  A lot...<br>
										maxissid says, of people have told me that they don't like golf but they 
										like SimGolf.  Hopefully they will...<br>
										maxisfetterman  presents the speaker with question #41 from ballade:
											<p><b>do you like golf?</b></p>
										maxissid says, tell their friends, and they will tell their friends, etc.
										maxissid says, I play once in a while and I enjoy watching Tiger Woods on 
										TV.  But I must say that...<br>
										maxissid says, golf can be a silly game as well as a fun game, I hope both 
										of those...<br>
										maxissid says, points of view come through in SimGolf.
										maxisfetterman  presents the speaker with question #46 from xyrix:<br>
											<p><b>If you could change one thing about the game what is it?</b></p>
										maxissid says, We've been getting a lot of great ideas from the forums that 
										we are...<br>
										maxissid says, putting into the upcoming patch.  There are a lot of new 
										ideas in SimGolf that...<br>
										maxissid says, we weren't quitesure how people would react to, especially 
										the sim vs. strategy question. I think...<br>
										maxissid says, I've learned that people get really get attached to their 
										courses and ...<br>
										maxissid says, don't want to quit after 50 years, or buy another property to 
										start over.  Were making some changes to allow that in the patch.<br>
										maxisfetterman  presents the speaker with question #57 from havoc933:<br>
											<p><b>When do you think we will see the patch?</b></p>
										maxissid says, We're testing it right now, I posted a list of changes on the 
										BBS yesterday.  I plan to have it available...<br>
										maxissid says, late this week or early next week.<br>
										maxisfetterman  presents the speaker with question #52 from giggas2:<br>
											<p><b>What were your influences as a kid? Also, what made you want to create 
										simulation games?</b></p>
										maxissid says, I played a lot of games when I was a kid, board games, card 
										games, war games.  I also did a lot of...<br>
										maxissid says, reading.  I think a lot of those kid interests show up in my 
										games: the Civil War, history,<br>
										maxissid says, pirates, railroads, etc. all to back to my childhood.
										maxisfetterman  presents the speaker with question #30 from xyrix:
											<p><b>What makes a sucessful game?</b></p>
										maxissid says, We focus on the first fifteen minutes and the last fifteen 
										minutes of game play when we design a game.  The game should be easy..
										maxissid says, to start playing and some cool stuff should happen in those 
										first fifteen minutes so that the player...<br>
										maxissid says, wants to 'see what happens next'.  There should also be 
										enough depth in the game that each time you...<br>
										maxissid says, stop playing you are already thinking about what you are 
										going to do different the...<br>
										maxissid says, next time.  I think these are two keys to a successful game.
										maxisfetterman  presents the speaker with question #61 from golfproadam:<br>
											<p><b>When you play SimGolf, what's your favorite type of match? Practice, 
										Championship, VS, etc...</b></p>
										maxissid says, I'll start with a couple of practice matches go get my skills 
										up.  I usually emphasize my...<br>
										maxissid says, fade, draw, and backspin skill because I require these shot a 
										lot in my...<br>
										maxissid says, hole designs.  Then I'll play a couple of matches.  Each of 
										the pros has a really different...<br>
										maxissid says, style so it's fun to play against them, head-to-head.  If I'm 
										feeling lucky...<br>
										maxissid says, I'll start a tournament, but my favorite is probably one v. 
										one.<br>
										maxisfetterman  presents the speaker with question #87 from hnvdb:<br>
											<p><b>How long have you been working on Sim Golf?</b></p>
										maxissid says, We started working on SimGolf in 2000, after putting the ill 
										fated...<br>
										maxissid says, Dinosaur project on the back burner.  We had a prototype 
										going very quickly.  From then on we just...<br>
										maxissid says, played and added features.  The folks as Maxis and Bing 
										Gordon from EA gave us a lot of support.<br>
										maxisfetterman  presents the speaker with question #89 from giggas2:
											<p><b>Will you post some of your created courses on the website? I can't speak 
										for anyone else, but I'd really like to play them!</b></p>
										maxismagaha kicks the ground angrily.<br>
										maxissid says, Yes, the exchange should be operational pretty soon and we 
										can start trading courses and...<br>
										maxissid says, trying to beat each other's low scores.  I've already seen 
										some of the courses you all have created and they...<br>
										maxissid says, are pretty cool, although there is a lot of variety.  I saw a 
										course today with four tees right...<br>
										maxissid says, next to each other, that was interesting. Some people are 
										really going crazy with...<br>
										maxissid says, the elevation tool!  There's a lot of creativity out there.<br>
										maxisfetterman  presents the speaker with question #54 from number1golfpro:<br>
											<p><b>Do you play any other video games, If so, what game is you favorite?</b></p>
										maxissid says, Yes, I do play a lot of games.  My son Ryan is 11 and we 
										enjoy playing together. My PC favorites..<br>
										maxissid says, are probably, Age of Empires, Diablo II, the Sims, 
										Rollercoaster Tycoon.  On console I've really...<br>
										maxissid says, gotten in to Gran Turismo 3, Madden 2002, and recently 
										Baldur's Gate.<br>
										maxisfetterman  presents the speaker with question #125 from k_kay:<br>
											<p><b>If you hadn't gotten into computer game creating, what do you think you'd 
										be doing?</b></p>
										maxissid says, hobby is probably music, I enjoy playing the piano and 
										writing music (thank you to...<br>
										maxissid says, the three of you out there who bought C.P.U Bach!)  So I hope 
										I'd be doing something to do with music.  But, I really...<br>
										maxissid says, can't imagine doing anything more fun than designing and 
										programming computer games.<br>
										maxisfetterman  presents the speaker with question #136 from xyrix:
											<p><b>What's your favorite part of making games?</b></p>
										maxissid says, I really enjoy the first couple of months the best.  This is 
										the time when you get to...<br>
										maxissid says, try out all sorts of ideas and see what's fun and what's not. 
										  <p><b>Some games come together...</b></p>
										maxissid says, really easily and some are very stubborn.  Civ and SimGolf 
										both were a lot of fun from the...<br>
										maxissid says, very beginning.  Around the middle of the project there are 
										some cool moments when...<br>
										maxissid says, new art gets added and your game suddenly starts to look 
										good.  The other fun...<br>
										maxissid says, part is after a game is released and you get to compare your 
										ideas about the...<br>
										maxissid says, game with all the people playing, it can be a real learning 
										experience!<br>
										maxisfetterman  presents the speaker with question #84 from xyrix:
											<p><b>What game prototypes/ideas were you playing w/ when making SG</b></p>
										maxissid says, I think SimGolf owes a lot to the Sims and Rollercoaster 
										Tycoon, two games which...<br>
										maxissid says, I played a lot while developing SimGolf.  The Sims broke some 
										interesting new...<br>
										maxissid says, ground in customization and community building - 
										Rollercoaster was just a lot...<br>
										maxissid says, of fun to play.  I tried to learn as much as I could from 
										these games and then add...<br>
										maxissid says, some of my own ideas.  I think this is how we evolve as an 
										industry, building upon...<br>
										maxissid says, the best ideas and implementations that have been created.
										maxisfetterman  presents the speaker with question #149 from reniusa:<br>
											<p><b>Which game are you the most proud of and why?</b></p>
										maxissid says, Well, each game is kind of like one of your children, each 
										one is special and...<br>
										maxissid says, unique in some way.  F15, F19, and Silent Service were games 
										that kind of showed...<br>
										maxissid says, that computer games could be interesting simulations and deal 
										with real-world...<br>
										maxissid says, event and ideas.  Pirates is still a favorite of mine for 
										taking a fun topic and turning it into...<br>
										maxissid says, a really playable game - people still tell my how the enjoyed 
										the open-ended game play and...<br>
										maxissid says, sense of limitless adventuring in Pirates!  Railroad Tycoon 
										was a place to try...<br>
										maxissid says, out a lot of the ideas that eventually turned into 
										Civilization: the idea of building instead of...<br>
										maxissid says, create an unpredictable situation.  Civilization is of course 
										a favorite because it seemed to strike a chord with...<br>
										maxissid says, so many player and really made the world safe for "strategy" 
										games.  Gettysburg was...<br>
										maxissid says, a dream of mine for a number of years until the technology 
										got to the point where I could...<br>
										maxissid says, really bring the battle to life on the computer screen.  But 
										my favorite game of all time???...<br>
										maxissid says, got to be SimGolf!  (today at least)  I was a great deal of 
										fun to design, it's really the first...<br>
										maxissid says, game where I found myself laughing out loud at the screen 
										time after time.  Even though I created the...<br>
										maxissid says, characters they still crack me up sometimes.   Well, it's 
										time to get going, thanks...<br>
										maxissid says, for all the questions, thanks for playing SimGolf. Hope to 
										chat again soon. Mishuno!
										<p><a href="/">HOME</a></p>
											</td>																	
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
		