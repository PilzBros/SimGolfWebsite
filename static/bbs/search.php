
		<html>
		<head>
			<title>SimGolf BBS - Search the BBS</title> 
			<link rel="stylesheet" type="text/css" href="/mainstyle.css">
			<script language="javascript" type="text/javascript">
			// Global variable(s)
			var gbPreloadFlag = false;
			
			// Change navbar images.  (rollovers)
			function changeNavbarImages(xsImageName, xsSuffix) {
				var vsCurSection = "chatbbs";
				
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
			<a href="/about/" ONMOUSEOVER="changeNavbarImages('about','over');" onmouseout="changeNavbarImages('about','');"><img src="/shared/images/navbar/about.gif" border="0" name="about" alt="About" width="145" height="60"></a><br>

			<!-- exchange BUTTON -->
			<a href="/exchange/" ONMOUSEOVER="changeNavbarImages('exchange','over');"  onmouseout="changeNavbarImages('exchange','');"><img src="/shared/images/navbar/exchange.gif" border="0" name="exchange" alt="Exchange" width="145" height="55"></a><br>

			<!-- chatbbs BUTTON -->
			<a href="/chatbbs/" ONMOUSEOVER="changeNavbarImages('chatbbs','over');"  onmouseout="changeNavbarImages('chatbbs','');"><img src="/shared/images/navbar/chatbbsdown.gif" border="0" name="chatbbs" alt="Chat/BBS" width="145" height="52"></a><br>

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
		
<table width="580" border="0" cellspacing="0" cellpadding="0">
	<tr>
		<td width="430">
		<font face="Arial, Helvetica, Sans-serif" size="2">
		<span class="Title">SimGolf BBS - Search the BBS</span>
		</font>
		</td>
		
		<td width="150" align="right" valign="top" nowrap><A HREF="search.php?&bbsID=21&openItemID=" TARGET="_self"><IMG SRC="images/icon_search.gif" WIDTH="20" HEIGHT="16" BORDER="0" ALIGN="TOP">Search the BBS</A></td>
	</tr>
	<tr>
		<td colspan="2">
		<A HREF="start.php?&bbsID=21&openItemID=&startRow=1">Start page</A> &gt; Search the BBS		</td>
	</tr>
</table>

<p>		<a name="bbsTop"></a>
		
<TABLE BORDER="0" CELLSPACING="0" CELLPADDING="3">
<FORM ACTION="search.php?&bbsID=21&openItemID=" METHOD="post">
	<TR VALIGN="top">
		<TD><FONT FACE="Arial, Helvetica, Sans-serif" SIZE="2"><B>Keywords:<FONT SIZE="4">&nbsp;</FONT></B></FONT></TD>
		<TD><FONT FACE="Arial, Helvetica, Sans-serif" SIZE="2"><INPUT TYPE="text" NAME="keywords" VALUE="" SIZE="40" MAXLENGTH="200"> <INPUT TYPE="submit" NAME="search" VALUE="Search"><BR><INPUT TYPE="radio" NAME="keyword_link" VALUE="and" CHECKED>match all words <INPUT TYPE="radio" NAME="keyword_link" VALUE="or">match any word</FONT></TD>
	</TR>
	<TR VALIGN="top">
		<TD><FONT FACE="Arial, Helvetica, Sans-serif" SIZE="2"><B>Scope:<FONT SIZE="4">&nbsp;</FONT></B></FONT></TD>
		<TD>
			<SELECT NAME="directoryID_search">
			<OPTION VALUE="" SELECTED>All categories</OPTION>
	<OPTION VALUE="63">SimGolf Clubhouse</OPTION>
<OPTION VALUE="64">Course Designers Corner</OPTION>
<OPTION VALUE="65">Story Room</OPTION>
<OPTION VALUE="66">Help</OPTION>
			</SELECT>
		</TD>
	</TR>
	<!--
	<TR VALIGN="top">
		<TD><FONT FACE="Arial, Helvetica, Sans-serif" SIZE="2"><B>Search:<FONT SIZE="4">&nbsp;</FONT></B></FONT></TD>
		<TD><FONT FACE="Arial, Helvetica, Sans-serif" SIZE="2"><INPUT TYPE="radio" NAME="type" VALUE="all" CHECKED>subject and message body <INPUT TYPE="radio" NAME="type" VALUE="subject">subject only</FONT></TD>
	</TR>
	-->
	<TR VALIGN="top">
		<TD><FONT FACE="Arial, Helvetica, Sans-serif" SIZE="2"><B>Author:<FONT SIZE="4">&nbsp;</FONT></B></FONT></TD>
		<TD><FONT FACE="Arial, Helvetica, Sans-serif" SIZE="2"><INPUT TYPE="text" NAME="author" VALUE="" SIZE="25" MAXLENGTH="200"> (optional) enter all or part of screen name</FONT></TD>
	</TR>
	<TR VALIGN="top">
		<TD><FONT FACE="Arial, Helvetica, Sans-serif" SIZE="2"><B>Message age:<FONT SIZE="4">&nbsp;</FONT></B></FONT></TD>
		<TD><FONT FACE="Arial, Helvetica, Sans-serif" SIZE="2"><SELECT NAME="age"><OPTION VALUE="" SELECTED>All</OPTION><OPTION VALUE="2">Last 2 days</OPTION><OPTION VALUE="7">Last 7 days</OPTION><OPTION VALUE="30">Last 30 days</OPTION><OPTION VALUE="90">Last 90 days</OPTION></SELECT></FONT></TD>
	</TR>
	<!--
	<TR VALIGN="top">
		<TD><FONT FACE="Arial, Helvetica, Sans-serif" SIZE="2"><B>Show:<FONT SIZE="4">&nbsp;</FONT></B></FONT></TD>
		<TD><FONT FACE="Arial, Helvetica, Sans-serif" SIZE="2"><SELECT NAME="maxRows_search"><OPTION VALUE="10">10</OPTION><OPTION VALUE="25" SELECTED>25</OPTION><OPTION VALUE="50">50</OPTION></SELECT> results per page</FONT></TD>
	</TR>
	-->
</FORM>
</TABLE>

<p>
<A HREF="start.php?&bbsID=21&openItemID=&startRow=1">Start page</A> &gt; Search the BBS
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
		