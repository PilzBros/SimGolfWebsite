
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
										<tr><td><img src="/shared/images/spacer.gif" alt="" width=1 height=5></td></tr>
										<tr><td><span class="ContentBoxHeader">Frequently Asked Questions</span>
										<P><b>Q: How do I raise the Imagination rating of my holes?</b><br>
										<P>A: The Imagination rating for holes is based on the different type of shots that golfers take when playing your holes. Holes that require your golfers to use any of the Fade, Draw, High-Backspin, and Low-Punch shots will inevitably have higher imagination ratings than those that only require straight shots or those that rely solely on accuracy. 
										<P><b>Q: How do the number of holes affect what type of course I have created?</b><br>
										<P>A: <br>
										<ul>
											<li>MC - "Municipal Course" are courses that have 0 to 5 holes
											<li>GC - "Golf Courses" are courses that have 6 to 9 holes
											<li>CC - "Country Clubs" are courses that have 10 to 17 holes
											<li>CC - "Championship Courses" are those that have exactly 18 holes
										</ul>														
										<P><b>Q: My skills seem to be limited depending upon the course type that I have.  How does each course category affect my maximum points in skills?</b><br>
										<P>A: <br>
										<ul>
											<li>MC - On a "Municipal Courses" you may have a max skill of 60% in any of your skills
											<li>GC - On a "Golf Course" you may have a max skill of 80% in any of your skills
											<li>CC - On a "Country Club Course" you may have a max skill of 100% in any of your skills
											<li>CC - On a "Championship Course" there is no maximum skill cap, and you may go beyond 100%
										</ul>					
										<P><b>Q: How does the Power Hitter skill affect my golfer?</b><br>
										<P>A: For every 10% that you put in the power hitter skill you gain 4 Yards on all hits.
										<P><b>Q: How does the Long Driver skill affect my golfer?</b><br>
										<P>A: For every 10% that you put into the Long Driver skill you gain 6 Yards for all drives from the tee.
										<P><b>Q: How does the driving range affect my golfers?</b><br>
										<P>A: The standard Driving Range adds 15 yards to drives for everyone who visits it, while the upgraded Driving Range adds 30 yards to those who visit it.
										<P><b>Q: Why is the Luck skill important, how is it used?</b><br>
										<P>A: The Luck skill affects your golfer's chance of hitting trees as well as increasing your chance to receive a "lucky bounce" toward the green in a normally bad shot.
										<P><b>Q: Why is the Recovery skill important, how is it used?</b><br>
										<P>A: The Recovery skill affects your golfers ability to continue gracefully after a bad shot.  For example a shot hit into the rough that would normally hamper your golfer's accuracy and distance would not affect your golfer as much if he/shee possesed the recovery skill.  Meaning, you can occasionally treat bad terrain as if it were fairway in terms of its modifiers for accuracy and distance.
										<P><b>Q: I need to expand, but I.M. Picky hasn't visited my course quite some time.  How do I get him to appear?</b><br>
										<P>A: I.M. Picky will visit your coursed based upon your courses current fun or skill rating.  For Easy and Moderate settings he will appear based upon your courses' Fun Rating, but for Difficult and Impossible, he will appear based on your courses' Skill Rating.
										<P><b>Q: I need to expand, but Ivana Richman hasn't visited my course quite some time.  How do I get her to appear?</b>
										<P>A: Ivana will visit your coursed based upon your courses current fun or skill rating.  For Easy and Moderate settings she will appear based upon your courses' Fun Rating, but for Difficult and Impossible, she will appear based on your courses' Skill Rating.
										<P><b>Q: I need more money but J.P. Bigdome hasn't visited my course quite some time.  How do I get him to appear</b>
										<p>A: J.P Bigdome will visit your course for every 2 holes that you build, so will visit your course a total of 9 times assuming you eventually build a 18 hole golf course.
										<p><b>Q: Why would a course designer want to use terrain that has a significant amount of bounce or roll?</b>
										<p>A: If you would like to make a hole "tricky" you could place firmer terrain (with higher roll and bounce ratings) in areas that golfers are likely to aim for so that their balls are redirected and respond in different ways.
										<p>In the screenshot image below for example, there is a hill that has firm fairway centered on it.  If golfer were to hit their ball to the center of the hill, the ball would either take an unexpected bounce or roll that could make it roll back down the hill.  This tactic would indirectly reward those golfers who have the long driver or power hitter skills since they would be able to hit it over the hill and possibly benefit from the ball rolling further if they could make it land on the other side of the hill.<br>
										<div align="center"><img src="images/course_image.jpg"></div>
										<p><b>Q: My trees and buildings always seem to look the same when I place them.  Is there any way that I can change their size or the direction they face?</b>
										<p>A: With the use of the TAB key on your keyboard after selecting an item from the interface that you would like to place you can then press the <tab> key to rotate buildings and landmarks, etc. or even adjust its size in the case of trees.
										<p><b>Q: I'm stuck, and have no idea how I'm going to get out of this money pit.  Is there any way to gain some quick cash?</b>
										<p>A: Yes, aside from home sites, which become available when silver members join; it is also possible to use a very simple money cheat in the game to gain some quick cash.  Simply press the "Shift" and "="  ("+") key on your keyboard to gain more money and access to landmarks.  Note that you can continue to hold it down for some really obscene amounts of money.
										<p><a href="index.php">HOME</a></p>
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
		