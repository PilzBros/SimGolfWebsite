<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">


<html>
<head>
	<title>SimGolf: Login/Registration</title> 
	<link rel="stylesheet" type="text/css" href="/mainstyle.css">
	<script language="javascript" type="text/javascript">
		
		// Global variable(s)
		var gbPreloadFlag = false;
		
		// Change navbar images.  (rollovers)
		function changeNavbarImages(xsImageName, xsSuffix) {
			var vsCurSection = "register";
			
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
		
	</script>
	
</head>

<body marginheight="2" topmargin="2" marginwidth="4" leftmargin="4" style="margin:2; padding:2" onload="preloadImages();">


<!-- Begin (top) Toolbar Section [toolbar.php]-->
<table border="0" cellspacing="0" cellpadding="0">
	<tr>
		<td>
			<a href="/"><img src="/shared/images/navbar/simgolflogo.gif" border="0" width="188" height="68" alt=""></a></td>
		<td>
			<a href="/registration/start.php" ONMOUSEOVER="changeNavbarImages('register','over');" ONMOUSEOUT="changeNavbarImages('register','');" ONMOUSEUP="changeNavbarImages('register','');"><img src="/shared/images/navbar/registerdown.gif" border="0" name="register" alt="Register" width="140" height="68"></a></td>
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

<table width="605" border="0" cellspacing="0" cellpadding="0">
	<tr>
		<td>
			<table border="0" cellpadding="0" cellspacing="0">
				<tr>
					<td colspan="3"><img src="/images_common/simgolf/images/registerheader.gif" width="566" height="24" border="0" alt="Register"></td>
				</tr>
				<tr>
					<td valign="top" width="2"><img src="/images_common/simgolf/images/longthickline.gif" width="2" height="255" border="0"></td>
					<td valign="top" width="25"><img src="/images_common/onepixel.gif" width="25" height="1" border="0"></td>
					<td valign="top" width="578">
						<table border="0" cellpadding="0" cellspacing="0">
							<tr>
								<td><img src="/images_common/onepixel.gif" width="1" height="20" border="0"></td>
							</tr>
							<tr>
								<td><span class="Title">Thank you for taking the time to register with Maxis</span></td>
							</tr>
							<tr>
								<td>&nbsp;</td>
							</tr>
							<tr>
								<!-- Begin content cell -->
								<td>
									<p><span class="Normal">You have just been sent an e-mail that will have instructions on how to activate your account. Please click the activation link in the e-mail in order to activate your account.</span></p>
									<p><span class="Normal">If you do not respond to the e-mail in a timely fashion, your account may be deleted and you will have to re-register.</span></p>
									<p><span class="Normal">As a Site Registered user, you can now log in to all Maxis websites. You can browse the Exchange, get Tips and Tricks, and watch the discussion on the BBS.</span></p>
									<p><span class="Normal">If you purchased a copy of any recent Maxis game, you can upgrade your Site Registration account to a Product Registration account by using the <a href="/edit_avatar/manage.php">account management</a> area.</span></p>
									<p><span class="Normal">We hope you enjoy your stay and thank you for joining our online community!</span></p>
									<p><span class="Normal">-Maxis Web Staff</span></p>
								</td>
							</tr>
						</table>
					</td>
				</tr>
			</table>
		</td>
	</tr>
</table>

<p><table width="605" border="0" cellspacing="0" cellpadding="0">
	<tr>
		<td colspan="3"><IMG SRC="/images_common/simgolf/images/footerh.gif" ALT="" WIDTH="605" HEIGHT="1"></td>
	</tr>
	
	<tr>
		<td width="1" valign="top"><IMG SRC="/images_common/simgolf/images/footerv.gif" ALT="" WIDTH="1" HEIGHT="23"></td>
		<td width="4" valign="top"><IMG SRC="/images_common/onepixel.gif" ALT="" WIDTH="4" HEIGHT="23"></td>
		<td width="600" valign="top">
		<IMG SRC="/images_common/onepixel.gif" ALT="" WIDTH="480" HEIGHT="4"><br>
		<span class="Legal">
		<nobr><a href="http://www.ea.com/global/legal/legalnotice.jsp" target="_blank">&copy;2002 Electronic Arts Inc. All rights reserved</a>&nbsp;&nbsp;&nbsp;
		<a href="http://www.ea.com/global/legal/tos.jsp" target="_blank">Terms of Service</a>&nbsp;&nbsp;&nbsp;
		<a href="http://www.ea.com/global/legal/privacy.jsp" target="_blank">Privacy Policy</a></nobr></span>
		</td>
	</tr>
</table></p>

</body>
</html>