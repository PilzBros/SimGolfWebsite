
		<html>
		<head>
			<title>SimGolf</title> 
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
										<tr><td><span class="ContentBoxHeader"><div align="center">For the Sims, It's Time to Play Outside in the Sun</div></span>
										<P><span class="ContentBoxFooter"><div align="center">By CHARLES HEROLD</div></span>
										<span class="ContentBox">
										<p>SHOULD probably go outside, sit in the park and enjoy the nice weather, but I think my Sims need that more than I do. Trapped in their pokey little house, they look a little peaked and pale from just sitting on the couch watching television. How can I leave them there while I frolic in the park? Instead I'll take my Sims to a virtual beach where they can play virtual volleyball and build virtual sand castles while I spend hours sitting at my very real computer. 
										
										<p>Sims: Vacation, from Maxis, is the latest expansion pack for The Sims, the phenomenally popular game in which you rule over virtual human beings as an almighty god, granting their wishes or blighting their lives. It is giving Sims everywhere the chance to get out, and giving Sims players yet another reason to stay in.
										
										<p>The Sims is an odd game, or perhaps more accurately an odd something-other-than-a-game, that combines the voyeurism of an ant farm with the charms of a dollhouse. You create people and decide whether they are more outgoing than neat, or more active than nice, and then watch them go about their lives. You monitor indicators of your characters' weariness or boredom and tell them what to do to feel better. Sims will actually make decisions on their own, but like most people, they make very bad decisions. Unlike real people, however, Sims welcome your advice.

										<p>While you may choose to make the goal of the game acquiring money or making friends, all that is really expected is that you keep your characters alive, and even that is optional. In fact, the game is a lot of fun to play badly. I remember when I moved five people into a one-bedroom house. Without enough beds, characters slept standing up or simply collapsed. The ever-occupied bathroom meant that no one could ever bathe, and garbage piled up everywhere. Finally everyone was too depressed to go to work, the money ran out and they all starved to death.
										
										<p>But you eventually form an attachment to your characters and want the best for them. As you watch them slaving at their jobs, trying to find a mate, growing jealous or getting bored, you begin to feel an obligation to make their lives a little better. And that is when you decide that it's not enough for your Sims to hang out in their houses reading the newspaper, and you run to the store and buy expansion packs that will give your Sims a richer, more fulfilling virtual life.
										
										<p>Vacation is the fourth Sims expansion pack, on the heels of Hot Date, which created a downtown section where you could try to pick up members of the opposite sex, or the same sex, for that matter, as Sims don't come with definite sexual identities. This latest addition is not fixated on romance, although your Sims can have long, meaningful conversations while soaking in a hot tub. Vacation is all about having fun. While peripheral characters like one in a shark suit prance about, your Sims can play volleyball, sail toy boats on the lake or have snowball fights. When my Sims went camping, I found one of them sitting at the campfire leading others in song, though I have no idea where she got the guitar. Sims are like that.
										
										<p>Packs like Vacation show just how ungamelike The Sims is. People pay $30 for it not because it changes the basic game but because it expands the universe they play in. One imagines that Maxis could continually create new expansion packs allowing the Sims to go on cruise ships, travel in Europe or even visit New York, where they could encounter residents wearing T-shirts saying "Welcome to New York - now go home." 
										
										<p>While The Sims: Vacation gives you a place for which you supply the people, Sid Meier's SimGolf, from Firaxis, gives you completed people and some wilderness on which you can build a golf course. The Sims lets you lead people by the nose, but SimGolf expects you to create a happy place that those little people will want to visit.
										
										<p>In many games the goal is to build a popular amusement park or a zoo or a casino, but SimGolf is set apart from the others by its easygoing charm. Little people wade through shallow streams and past windmills, chatting about the game while dolphins play in the nearby lakes. Eagles soar above and the sky is full of blimps and hot-air balloons. The tenor of the characters' conversations is governed by how much they enjoy the course that you create: if they have a happy experience, their conversations will end joyfully and you will be rewarded with a burst of sprightly jazz.
										
										<p>To make these people happy, you have to give them a really great golf course, one that is challenging without being aggravating. There must be benches to sit on when the players get tired, attractive landmarks and flowers to keep them from getting bored and snack bars to keep them energized. 
										
										<p>SimGolf makes it easy to know what your customers want. "I'm tired," one says. "I'm thirsty," another complains. "Why do I have to walk up this hill? Who designed this course?" Players will snap their little clubs in two, scream that they hate your course, golf and life itself, and storm away. 
										
										<p>Satisfy them, and your little golfers will change their complaints to praise, talking about the pretty scenery and the imaginative holes, happy as can be. You might even attract important people like Ivana Richman, who will give you a decorative sundial if she has fun. 
										
										<p>Once you've built your course, you can play on it. This is a simple system whereby you select a stroke and then hope for the best. Like a role-playing game, it allots you a certain number of points for luck, skill, strength and other useful golfing traits; make a lucky shot and your luck will go up, flub an easy shot and your skill will go down. While not especially challenging or difficult, playing your course is a very good way to see how well designed it is; if something annoys you, you'll want to change it. Make a good shot and you'll hear applause, although it is unclear who exactly is applauding.
										
										<p>Like The Sims, SimGolf asks little of the player. You have to make enough money to keep the course going, but if you're happy with a moderately successful course, you can stop building and just hang out playing golf. Or you can tweak each hole until it gets nothing but accolades. Or you can start a new golf course in another country, my favorite being a rugged spot in Ireland. Or you can work to get your course accepted for tournaments by the SimGolf Association, so you can compete with famous golfers like Nick Jacklaus and Tiger Forest. 
										
										<p>While other games hold you in thrall with challenges that keep you playing until you kill one more demon or unravel one more puzzle, there is never any pressing reason to continue playing SimGolf or The Sims. Play on you do, however, hour after hour, mesmerized by the unfolding of virtual lives. But at the risk of sounding like someone's mom, it's a nice day and the sun is shining: turn that thing off and go play outside.</p>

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
		