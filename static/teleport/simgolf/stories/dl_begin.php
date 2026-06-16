
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">

<html>
<head>
	<title>Download</title>

<LINK REL=StyleSheet HREF='./stylesheet.css' TYPE='text/css'>

<style>
<!-- Predefine all layers here
#StatusBox  {position:absolute}
#progressbar  {position:absolute}
-->
</style>


<script language="Javascript">
// pre-load progress bar images
product = "simgolf";
progress0 = new Image();
progress0.src = "/teleport/" + product +"/images/0.gif";
progress10 = new Image();
progress10.src = "/teleport/" + product +"/images/10.gif";
progress20 = new Image();
progress20.src = "/teleport/" + product +"/images/20.gif";
progress30 = new Image();
progress30.src = "/teleport/" + product +"/images/30.gif";
progress40 = new Image();
progress40.src = "/teleport/" + product +"/images/40.gif";
progress50 = new Image();
progress50.src = "/teleport/" + product +"/images/50.gif";
progress60 = new Image();
progress60.src = "/teleport/" + product +"/images/60.gif";
progress70 = new Image();
progress70.src = "/teleport/" + product +"/images/70.gif";
progress80 = new Image();
progress80.src = "/teleport/" + product +"/images/80.gif";
progress90 = new Image();
progress90.src = "/teleport/" + product +"/images/90.gif";
progress100 = new Image();
progress100.src = "/teleport/" + product +"/images/100.gif";


var prog = 0;
var timerId = 0;

function Download(asset_id, asset_type, server, script)
{
	if ( !document.Teleporter.InitStoryTele( server ))
	{
		window.alert( "SimGolf must be installed to use the Exchange." );
		return "-1";
	}
	var simsDir = document.Teleporter.GetSimGolfPath();
	if (  !simsDir || simsDir.length < 3 )
	{
		window.alert( "Can't find the SimGolf installation." );
		return "-1";
	}

	StatusBox.innerHTML = "Contacting Simgolf server.";

	var down = document.Teleporter.StartDownload( script, asset_id );
	if ( down )
	{
		document['progress'].src = progress0.src;
		timerId = setInterval( "Progressing()", 100 );
	}
	else
	{
		StatusBox.innerHTML = "Download failed.";
	}
	return down;
}

function Progressing()
{
	var sComplete = document.Teleporter.GetPercentComplete();
	var iComplete = parseInt( sComplete );

	prog = 0;
	var p = iComplete - 9;
	while ( 0 < p )
	{
		prog += 10;
		p -= 10;	
	}
	
	if ( 10 <= prog )
	{
		StatusBox.innerHTML = "Download in progress.";
	}
	
	if ( 100 < prog )
	{
		prog = 100;
	}
	
	eval( "imgName = progress" + prog + ".src;" );
	document['progress'].src = imgName;

	if ( 100 <= iComplete )
	{
		clearInterval( timerId );
		var outcome = document.Teleporter.GetOutcome();
		StatusBox.innerHTML = outcome;
		if ( outcome  == "Successful download.")
		{
			document.location.href="dl_success.html";
		}
	}
}

function IsNetscape()
{
	var browser = navigator.appName;
	if ( 0 <= browser.search( "Nav" ) || 0 <= browser.search( "nav" ))
	{
		return true;
	}
	if ( 0 <= browser.search( "Netsc" ) || 0 <= browser.search( "netsc" ))
	{
		return true;
	}	
	return false;
}

function begin()
{
	if ( IsNetscape())
	{
		var msg = "The Simgolf Story Teleporter requires Internet Explorer.";
		window.alert( msg );
		return;
	}

	Download( , "", "simgolf.ea.com", "/teleport/simgolf/stories/dl_manager.php"	);
}

</script>
</head>

<body onload='begin()' bgcolor="white" link="#113399" alink="#113399" vlink="gray">
	      		<table border=0 cellpadding=0 cellspacing="0" align="center" width="460">
						<tr> 
							<td>&nbsp;</td>
						</tr>
						<tr> 
							<td><img src="/exchange/images/downloadstoriesheader.gif" alt="Download Story" border=0 width="460" height="46"></td>
						</tr>
						<tr>							
		                <td valign="top"> 
		                  <table bgcolor="#004d24" width="460" border=0 cellpadding=0 cellspacing=0 align="center">
		                    <!-- Begin outer table that makes the border -->							 
		                    <tr> 
												
		                      <td valign="center"> 
		                        <table bgcolor="#FFFEE6" width=458 border=0 cellpadding=0 cellspacing=0 align="center">
														<!-- Begin the inner table that makes the border -->
														<tr> 
															<td><img src="/shared/images/spacer.gif" alt="" width=10 height=1></td>															  
										                    <td align="center" valign="top"> 
										                         <table border=0 cellpadding=0 cellspacing=0>
																	<tr> 
																		<td><img src="/shared/images/spacer.gif" alt="" width=1 height=5></td>
																			</tr>
																			<tr> 
																				<td> 
																					<table border=0 cellpadding=0 cellspacing=0 bgcolor="#FFFEE6">
																						<tr> 
																					      <td> 
																						  	<table border=0 cellpadding=0 cellspacing=0 bgcolor="#FFFEE6" width="400">
																								<tr>
																									<td>
																										<img src="images/onepixel.gif" width=1 height=150>
																									</td>
																								</tr>
																								<TR>
																									<TD>
																										<font size="2" face="Arial,Helvetica,sans-serif" color="#000000">
																										<ul>
																											<li>In the "Save As..." dialog box, please choose a Theme folder.
																											<li>Save downloaded Stories in the Text or Firaxis folders.
																											<li>We recommend that you do <b>NOT</b> rename the file.
																											<li>Do <b>NOT</b> save Stories to Championship folder.
																										</ul>
																										</font>																																																		
																									</TD>
																								</TR>
																								<tr>
																									<td>
																										<div id="StatusBox" class="NoBorderBox" style="Z-INDEX: 0; LEFT: 80px; WIDTH: 340px; POSITION: absolute; TOP: 120px; HEIGHT: 35px"></div>
																										<div id="progressbar" style="Z-INDEX: 0; LEFT: 90px; WIDTH: 309px; POSITION: absolute; TOP: 190px; HEIGHT: 43px" visibility="show"><IMG style="WIDTH: 307px; HEIGHT: 22px" height="50" alt="" src="/teleport/simgolf/images/0.gif" width="50" border="0" name="progress"><br></div>																										             
																									</td>
																								</tr>
																							</table>
																					      </td>
																					    </tr>
																					    <tr> 																		 
																					      	<td>&nbsp;</td>
																					    </tr>
																					    <tr> 
																					      <td height="2"><img src="images/onepixel.gif" width=1 height=25></td>
																					    </tr>
																					  </table>									
																				</td>
																			</tr>
																			<tr> 
																				 <td><img src="/shared/images/spacer.gif" alt="" width=1 height=5></td>
																			</tr> <!--  -->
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
								<tr>
								  <td>
								  		<center>
										<object 
										name=Teleporter
										ID="Teleporter"
										codeBase="MaxisGolfTeleX.cab#version=1,0,0,4"
										classid="CLSID:08EE4BCE-527E-4760-B11A-B829415E9103"
										width=20
										height=20>
										</object>
										</center>
								  </td>
  								</tr>
							</table>
</body>
</html>











