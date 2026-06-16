
		<html>
		<head>
			<title>SimGolf: Exchange</title> 
			<link rel="stylesheet" type="text/css" href="/mainstyle.css">
			<script language="javascript" type="text/javascript">
				
				// Global variable(s)
				var gbPreloadFlag = false;
				
				// Change navbar images.  (rollovers)
				function changeNavbarImages(xsImageName, xsSuffix) {
					var vsCurSection = "exchange";
					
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
			<a href="/exchange/" ONMOUSEOVER="changeNavbarImages('exchange','over');"  onmouseout="changeNavbarImages('exchange','');"><img src="/shared/images/navbar/exchangedown.gif" border="0" name="exchange" alt="Exchange" width="145" height="55"></a><br>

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
		
<!-- /////////// Begin breadcrumbs table //////////// -->
<table border=0 cellpadding=0 cellspacing=0 width=585>
	<tr>						
		<td align="left">
		  <A href="/" target="_top"><font size="2" face="Arial,Helvetica,sans-serif" color="#000099"><b>SimGolf</b></font></a>
		  <font size="2" face="Arial,Helvetica,sans-serif" color="#3666b4"><b> : </b></font>
		  <font size="2" face="Arial,Helvetica,sans-serif" color="#999999"><b>SimGolf Exchange</b></font>
		</td>						
	</tr>
</table>						
<!-- /////////// End breadcrumbs table //////////// -->

<!-- /////////// Begin main CONTENT table //////////// -->
<table border=0 cellpadding=0 cellspacing=0 width=585>
	<tr>	<!-- Begin spacing control row -->
		<td><img src="/shared/images/spacer.gif" alt="" width=245 height=10></td>	<!-- 1st Column -->
		<td><img src="/shared/images/spacer.gif" alt="" width=20 height=1></td>	<!-- 2nd Column -->
		<td><img src="/shared/images/spacer.gif" alt="" width=330 height=1></td>	<!-- 3rd Column -->
	</tr>
	<tr>
		<td align="center" valign="top"> <!-- Begin left-hand content block -->
			<table border=0 cellpadding=0 cellspacing=0>
				<tr><td><img src="/exchange/images/exchangeheader.gif" alt="Exchange" border=0></td></tr>
				<tr>
					<td>
						<table bgcolor="#004d24" width=245 border=0 cellpadding=0 cellspacing=0> <!-- Begin outer table that makes the border -->
							<tr>
								<td align="center" valign="center">
									<table bgcolor="#FFFEE6" width=243 border=0 cellpadding=0 cellspacing=0> <!-- Begin the inner table that makes the border && holds the left-hand content -->
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=10 height=1></td>
											<td>
												<table border=0 cellpadding=0 cellspacing=0>
													<tr><td><img src="/shared/images/spacer.gif" alt="" width=1 height=5></td></tr>
													<tr><td><span class="ContentBoxHeader">Welcome to the Exchange!</span><br><span class="ContentBox">The Exchange is where you can trade courses and golf stories with other SimGolf fans!</span></td></tr>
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
				
				<tr><td><img src="/shared/images/spacer.gif" alt="" width=1 height=10></td></tr>
				
				<tr><td><img src="/exchange/images/coursequicklistsheader.gif" alt="Courses QuickList" border=0></td></tr>
				<tr>
					<td>
						<table bgcolor="#004d24" width=245 border=0 cellpadding=0 cellspacing=0> <!-- Begin outer table that makes the border -->
							<tr>
								<td align="center" valign="center">
									<table bgcolor="#FFFEE6" width=243 border=0 cellpadding=0 cellspacing=0> <!-- Begin the inner table that makes the border && holds the left-hand content -->
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=10 height=1></td>
											<td>
												<table border=0 cellpadding=0 cellspacing=0>
													<tr><td><img src="/shared/images/spacer.gif" alt="" width=1 height=5></td></tr>
													<tr>
														<td>																			
															<p>																				
															<a href="courses/results.php?resultOrderBy=CREATION_DATE&resultOrderByDirection=DESC"><b>
2															New Courses Teleported Today!</b></a>
															
															<p>
															
	<span class="ContentBoxHeader">Newest &amp; Hottest</span><br>
	<font size="1">
	<a href="/exchange/courses/results.php?resultOrderBy=CREATION_DATE&resultOrderByDirection=desc">Newest Courses</a><br>
	<a href="/exchange/courses/results.php?resultOrderBy=RANKING_AVERAGE&resultOrderByDirection=desc">Highest-Rated Courses</a><br>
	<a href="/exchange/courses/results.php?resultOrderBy=DOWNLOAD_COUNT&resultOrderByDirection=desc">Most-Downloaded Courses</a><br>
	<a href="/exchange/courses/results.php?searchType=RANDOM">Random Courses</a><br>
	</font>
	
	<p>
	<span class="ContentBoxHeader">By Course Types</span><br>
	<font size="1">
	<a href="/exchange/courses/results.php?resultOrderBy=YARDS&resultOrderByDirection=desc">Longest Courses</a><br>
	<a href="/exchange/courses/results.php?resultOrderBy=YARDS&resultOrderByDirection=asc">Shortest Courses</a><br>
	<a href="/exchange/courses/results.php?resultOrderBy=CASH&resultOrderByDirection=desc">Richest Courses</a><br>
	<a href="/exchange/courses/results.php?resultOrderBy=FUN_RATING&resultOrderByDirection=desc">Funnest Courses</a><br>
	<a href="/exchange/courses/results.php?resultOrderBy=SKILL_RATING&resultOrderByDirection=desc">Highest Skill Courses</a><br>
	<a href="/exchange/courses/results.php?resultOrderBy=SKILL_RATING&resultOrderByDirection=asc">Lowest Skill Courses</a><br>
	<a href="/exchange/courses/results.php?resultOrderBy=IMAGINATION&resultOrderByDirection=desc">Most Imaginative Courses</a><br>
	</font>
	
	<p>
	<span class="ContentBoxHeader">Other</span><br>
	<font size="1">
	<a href="/exchange/courses/results.php?searchType=MYUPLOADS">My Courses</a><br>
	</font>
														</td>
													</tr>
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
			
			<!--------begin stories quicklists area--------->
			<table border=0 cellpadding=0 cellspacing=0>
				<tr> 
					<td>&nbsp;</td>
				</tr>
				<tr> 
					<td><img src="/exchange/images/storyquicklistsheader.gif" alt="Story QuickLists" border=0></td>
				</tr>
				<tr> 
					<td> 
						<table bgcolor="#004d24" width=245 border=0 cellpadding=0 cellspacing=0>
							<!-- Begin outer table that makes the border -->
							<tr> 
								<td align="center" valign="center"> 
									<table bgcolor="#FFFEE6" width=243 border=0 cellpadding=0 cellspacing=0>
										<!-- Begin the inner table that makes the border && holds the left-hand content -->
										<tr> 
											<td><img src="/shared/images/spacer.gif" alt="" width=10 height=1></td>
											<td> 
												<table border=0 cellpadding=0 cellspacing=0>
													<tr> 
														<td><img src="/shared/images/spacer.gif" alt="" width=1 height=5></td>
													</tr>
													<tr> 
														<td> 
															<p>																				
															<a href="stories/results.php?resultOrderBy=CREATION_DATE&resultOrderByDirection=DESC"><b>
66<!-- :ONTAP: -->															New Stories Teleported Today!</b></a>
															
															<p>
															
	<span class="ContentBoxHeader">Newest &amp; Hottest</span><br>
	<font size="1">
	<a href="/exchange/stories/results.php?resultOrderBy=CREATION_DATE&resultOrderByDirection=desc">Newest Stories</a><br>
	<a href="/exchange/stories/results.php?resultOrderBy=DOWNLOAD_COUNT&resultOrderByDirection=desc">Most-Downloaded Stories</a><br>
	</font>
	
	<p>
	<span class="ContentBoxHeader">By Story Genre</span><br>
	<font size="1">
	<a href="/exchange/stories/results.php?genre=A&resultOrderBy=CREATION_DATE&resultOrderByDirection=desc">Adventure</a><br>
	<a href="/exchange/stories/results.php?genre=C&resultOrderBy=CREATION_DATE&resultOrderByDirection=desc">Comedy</a><br>
	<a href="/exchange/stories/results.php?genre=F&resultOrderBy=CREATION_DATE&resultOrderByDirection=desc">Family</a><br>
	<a href="/exchange/stories/results.php?genre=G&resultOrderBy=CREATION_DATE&resultOrderByDirection=desc">Golf</a><br>
	<a href="/exchange/stories/results.php?genre=H&resultOrderBy=CREATION_DATE&resultOrderByDirection=desc">Horror</a><br>
	<a href="/exchange/stories/results.php?genre=L&resultOrderBy=CREATION_DATE&resultOrderByDirection=desc">Life</a><br>
	<a href="/exchange/stories/results.php?genre=M&resultOrderBy=CREATION_DATE&resultOrderByDirection=desc">Mystery</a><br>
	<a href="/exchange/stories/results.php?genre=P&resultOrderBy=CREATION_DATE&resultOrderByDirection=desc">Pets</a><br>
	<a href="/exchange/stories/results.php?genre=R&resultOrderBy=CREATION_DATE&resultOrderByDirection=desc">Romance</a><br>
	<a href="/exchange/stories/results.php?genre=S&resultOrderBy=CREATION_DATE&resultOrderByDirection=desc">SciFi</a><br>
	<a href="/exchange/stories/results.php?genre=x&resultOrderBy=CREATION_DATE&resultOrderByDirection=desc">Miscellaneous</a><br>
	</font>
	
	<p>
	<span class="ContentBoxHeader">Other</span><br>
	<font size="1">
	<a href="/exchange/stories/results.php?searchType=MYUPLOADS">My Stories</a><br>
	</font>
														</td>
													</tr>
													<tr> 
														<td><img src="/shared/images/spacer.gif" alt="" width=1 height=5></td>
													</tr>
												</table>
											</td>
											<td><img src="/shared/images/spacer.gif" alt="" width=10 height=1></td>
										</tr>
									</table>
									<!-- End the inner table that makes the border -->
								</td>
							</tr>
							<tr> 
								<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>
							</tr>
							<!-- This forms the bottom edge of the colored border -->
						</table>
						<!-- End the outer table that makes the border -->
					</td>
				</tr>
			</table>
		</td> <!-- End left-hand content block -->
		
		<td align="center"><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>
		
		<td align="center" valign="top"> <!-- Begin right-hand content block -->
			<table border=0 cellpadding=0 cellspacing=0>
				<tr><td><img src="/exchange/images/coursesheader.gif" alt="Search for Courses" border=0></td></tr>
				<tr>
					<td>
						<table bgcolor="#004d24" width=330 border=0 cellpadding=0 cellspacing=0> <!-- Begin outer table that makes the border -->
							<tr>
								<td align="center" valign="center">
									<table bgcolor="#FFFEE6" width=328 border=0 cellpadding=0 cellspacing=0> <!-- Begin the inner table that makes the border && holds the left-hand content -->
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=10 height=5></td>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>
											<td><img src="/shared/images/spacer.gif" alt="" width=10 height=1></td>
										</tr>
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>
											<td>
												<!-- ---------- Begin inner guts of Courses search by text and search by courses ----------- -->
												
												<form action="courses/results.php" method="get"> <!-- Begin Search by Text -->
												<table border="0">
													<tr valign="bottom">
														<td rowspan=2 height="53"><input type="image" src="images/searchbutton.gif" width="78" height="32" border="0"></td>
														<td colspan=3><span class="search">Search by Text:</span></td>
													</tr>
													<tr valign="top">
														<td><input type="text" name="keywords" value="" size="16" maxlength="64"></td>
														<td><input type="checkbox" name="keywords_exact" value="true"></td>
														<td><span class="search">Exact match</span></td>
													</tr>
												</table>
				                                </form>	<!-- End Seach by Text -->
												
												<!-- Begin Search by Stories -->
												<form action="courses/search.php" method="get">
												<table border="0" cellspacing="0" cellpadding="0">
													<tr> 
														<td colspan="3"><span class="ContentBox"><b>Search Courses...</b></span></td>
													</tr>
													<tr> 
														<td width="53" valign="top" align="left">
															<img src="/shared/images/spacer.gif" width="1" height="7" border="0" alt=""><br>
															<input type="image" src="images/coursesbutton.gif" alt="Search Courses" border="0">
														</td>
														<td align="left" valign="top">
															<!-- Begin Radio buttons section -->
															<table border=0>
																<tr>
																	<td><img src="/shared/images/spacer.gif" width="5" height="1" border="0" alt=""></td>
																	<td><img src="/shared/images/spacer.gif" width="90" height="1" border="0" alt=""></td>
																</tr>
																<tr><td align="right"><input type="radio" name="search_type" value="all" checked></td><td><span class="ContentBox">All Courses</span></td></tr>
																<tr><td align="right"><input type="radio" name="search_type" value="refine"></td><td><span class="ContentBox">Courses by Type...</span></td></tr>																						
															</table>
															
															<!-- End Radio buttons section -->
														</td>
														<td align="center" valign="top">&nbsp;</td>
													</tr>
												</table>
												</form>
												
												<!-- Begin Search by Story Type -->
												<table border="0" cellspacing="0" cellpadding="0">
													<tr> 
														<td colspan="3"><span class="ContentBox"><b>Upload Courses...</b></span></td>
													</tr>
													<tr> 
														<td width="53" valign="top" align="left">
															<img src="/shared/images/spacer.gif" width="1" height="7" border="0" alt=""><br>
															<a href="/teleport/simgolf/ul_browse.php"><img src="images/uploadbutton.gif" border="0" alt="Upload Courses"></a>
														</td>
														<td align="left" valign="top">
															<!-- Begin Radio buttons section -->
															<table border=0>
																<tr>
																	<td><img src="/shared/images/spacer.gif" width="5" height="1" border="0" alt=""></td>
																	<td><img src="/shared/images/spacer.gif" width="90" height="1" border="0" alt=""></td>
																</tr>
																<tr><td align="left" colspan="2"><span class="ContentBox">Click Here to Upload Courses</span></td></tr>																																										
															</table>
															<!-- End Radio buttons section -->
														</td>
														<td align="center" valign="top"><img src="images/coursesmini.gif" alt=""></td>
													</tr>
													<tr> 
														<td colspan="3"> <img src="/shared/images/spacer.gif" width="1" height="5" border="0" alt=""><br>
															<span class="ContentBoxFooter">Select an option and click the button to begin your search.</span>
														</td>
													</tr>
												</table>
												<!-- ---------- End inner guts of Courses search by text and search by courses ----------- -->
											</td>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>
										</tr>
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=10 height=5></td>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>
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
			
			<!------------ Begin Stories Table ------------->
			<table border=0 cellpadding=0 cellspacing=0>
				<tr><td><img src="/exchange/images/storiesheader.gif" alt="Seach for Stories" border=0></td></tr>
				<tr>
					<td>
						<table bgcolor="#004d24" width=330 border=0 cellpadding=0 cellspacing=0> <!-- Begin outer table that makes the border -->
							<tr>
								<td align="center" valign="center">
									<table bgcolor="#FFFEE6" width=328 border=0 cellpadding=0 cellspacing=0> <!-- Begin the inner table that makes the border && holds the left-hand content -->
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=10 height=5></td>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>
											<td><img src="/shared/images/spacer.gif" alt="" width=10 height=1></td>
										</tr>
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>
											<td>
												<!-- ---------- Begin inner guts of Stories search by text and search by stories ------------->
												<!-- Begin Search by Text -->
												<form action="stories/results.php" method="get">
												<table border="0">
													<tr valign="bottom">
														<td rowspan=2 height="53"><input type="image" src="images/searchbutton.gif" width="78" height="32" border="0"></td>
														<td colspan=3><span class="search">Search by Text:</span></td>
													</tr>
													<tr valign="top">
														<td><input type="text" name="keywords" value="" size="16" maxlength="64"></td>
														<td><input type="checkbox" name="keywords_exact" value="true"></td>
														<td><span class="search">Exact match</span></td>
													</tr>
												</table>
				                                </form>
												<!-- End Seach by Text -->
												
												<!-- Begin Search by Stories -->
												<form action="stories/search.php" method="get">
												<table border="0" cellspacing="0" cellpadding="0">
													<tr> 
														<td colspan="3"><span class="ContentBox"><b>Search Stories...</b></span></td>
													</tr>
													<tr> 
														<td width="53" valign="top" align="left">
															<img src="/shared/images/spacer.gif" width="1" height="7" border="0" alt=""><br>
															<input type="image" src="images/storiesbutton.gif" alt="Search Stories" border="0">
														</td>
														<td align="left" valign="top">
															<!-- Begin Radio buttons section -->
															<table border=0>
																<tr>
																	<td><img src="/shared/images/spacer.gif" width="5" height="1" border="0" alt=""></td>
																	<td><img src="/shared/images/spacer.gif" width="90" height="1" border="0" alt=""></td>
																</tr>
																<tr><td align="right"><input type="radio" name="search_type" value="all" checked></td><td><span class="ContentBox">All Stories</span></td></tr>
																<tr><td align="right"><input type="radio" name="search_type" value="refine"></td><td><span class="ContentBox">Stories by Type...</span></td></tr>
															</table>
															<!-- End Radio buttons section -->
														</td>
														<td align="center" valign="top">&nbsp;</td>
													</tr>
												</table>
												</form>
												
												<!-- Begin Create Stories -->
												<table border="0" cellspacing="0" cellpadding="0">
													<tr> 
														<td colspan="3"><span class="ContentBox"><b>Create and Upload a Story...</b></span></td>
													</tr>
													<tr> 
														<td width="53" valign="top" align="left">
															<img src="/shared/images/spacer.gif" width="1" height="7" border="0" alt=""><br>
															<a href="/teleport/simgolf/stories/create.php"><img src="images/createstoriesbutton.gif" border="0" alt="Create a Story"></a>
														</td>
														<td align="left" valign="top">
															<!-- Begin Radio buttons section -->
															<table border=0>
																<tr>
																	<td><img src="/shared/images/spacer.gif" width="5" height="1" border="0" alt=""></td>
																	<td><img src="/shared/images/spacer.gif" width="90" height="1" border="0" alt=""></td>
																</tr>
																<tr><td align="left" colspan="2"><span class="ContentBox">Create and upload your stories here!</span></td></tr>
															</table>
															<!-- End Radio buttons section -->
														</td>
														<td align="center" valign="top"><img src="images/storiesmini.gif" alt=""></td>
													</tr>
													<tr> 
														<td colspan="3"> <img src="/shared/images/spacer.gif" width="1" height="5" border="0" alt=""><br>
															<span class="ContentBoxFooter">Select an option and click the button to begin your search.</span>
														</td>
													</tr>
												</table>
												<!-- ---------- End inner guts of Stories search by text and search by stories ----------- -->
											</td>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>
										</tr>
										<tr>
											<td><img src="/shared/images/spacer.gif" alt="" width=10 height=5></td>
											<td><img src="/shared/images/spacer.gif" alt="" width=1 height=1></td>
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
		</td> <!-- End right-hand content block -->
	</tr>
</table> <!-- ////////// End main CONTENT table ////////// -->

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
		