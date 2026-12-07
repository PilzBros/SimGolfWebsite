<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Loading Exchange listing… — SimGolf Archive</title>
<meta name="robots" content="noindex">
<script>
// This static results.php reproduces exchange_recover.py's query_slug rule and
// redirects the original dynamic listing URL to its flattened browse page.
(function () {
  var ALLOW = ["avatar10022665","avatar10075204","avatar10110945","avatar10121804","avatar10124768","avatar10148531","avatar10170199","avatar10327460","avatar103466","avatar10352565","avatar10583191","avatar10618409","avatar10629893","avatar10901806","avatar10973391","avatar11156320","avatar11248472","avatar11365746","avatar11390922","avatar11427526","avatar11432866","avatar11440253","avatar118130","avatar136384","avatar136595","avatar1608905","avatar188656","avatar2022696","avatar209306","avatar2124690","avatar2264741","avatar227442","avatar2368740","avatar261257","avatar268797","avatar3926633","avatar404612","avatar4256939","avatar4563092","avatar481571","avatar4939577","avatar5034598","avatar5076542","avatar5092758","avatar5327586","avatar5357623","avatar5384108","avatar5387531","avatar5450228","avatar546357","avatar5578650","avatar5752558","avatar5753965","avatar5754116","avatar5755744","avatar5764548","avatar5765596","avatar5773813","avatar5775651","avatar5783688","avatar5784752","avatar5788926","avatar5794406","avatar5795117","avatar5795748","avatar580056","avatar5803136","avatar5807749","avatar5809940","avatar5810340","avatar5813143","avatar5818202","avatar5824973","avatar5825324","avatar5827200","avatar5830654","avatar5838121","avatar5859413","avatar586830","avatar5872044","avatar5914306","avatar5935074","avatar5939613","avatar5946646","avatar5961004","avatar5961110","avatar5966413","avatar5966499","avatar5970471","avatar5978026","avatar6030350","avatar6046699","avatar6056730","avatar6057278","avatar6144223","avatar6181340","avatar6222913","avatar6262457","avatar6300838","avatar6328305","avatar6340581","avatar6376311","avatar6402893","avatar6406354","avatar6435164","avatar6474974","avatar6480616","avatar6482164","avatar6487871","avatar6493863","avatar6509695","avatar6512234","avatar6531850","avatar6577034","avatar6603100","avatar6649370","avatar6673354","avatar6686317","avatar6812477","avatar6843550","avatar6906650","avatar6920138","avatar6949805","avatar6990205","avatar6991267","avatar7000248","avatar7024555","avatar7029768","avatar7081217","avatar7085693","avatar7115525","avatar7115895","avatar7123112","avatar7130626","avatar7167193","avatar7185043","avatar7192418","avatar7195755","avatar7208276","avatar7216484","avatar7216630","avatar7221792","avatar7229801","avatar7253716","avatar7258195","avatar7260994","avatar7294861","avatar7312284","avatar7344438","avatar7359922","avatar7361188","avatar738885","avatar7417414","avatar7423129","avatar7433760","avatar7443897","avatar7444083","avatar7447548","avatar7458461","avatar7525690","avatar7545035","avatar7549755","avatar7551222","avatar7556641","avatar7572587","avatar7606913","avatar7622641","avatar8043907","avatar8046407","avatar8058932","avatar8135496","avatar8178097","avatar8184153","avatar8245280","avatar8354051","avatar8374013","avatar8392178","avatar8400725","avatar8414852","avatar8417410","avatar8467750","avatar8542171","avatar8575006","avatar8677800","avatar8801716","avatar8870461","avatar9075003","avatar9099243","avatar9161164","avatar9203896","avatar9259625","avatar9315143","avatar9365972","avatar9444409","avatar9455512","avatar9589241","avatar9739734","avatar9753293","avatar9780473","avatar9798929","avatar9819076","avatar9833877","avatar9902190","avatar9902359","avatar996607","cash-desc","creation_date-desc","default","download_count-desc","fun_rating-desc","imagination-desc","kw-2002-pga","kw-augusta","kw-bethpage","kw-british-open-2002","kw-ryder-cup","kw-us-open","ranking_average-desc","skill_rating-asc","skill_rating-desc","yards-asc","yards-desc"];
  var p = new URLSearchParams(location.search);
  function g(k){ return p.get(k) || ""; }
  var order = g("resultOrderBy").toLowerCase();
  var dir = g("resultOrderByDirection").toLowerCase();
  var parts = [];
  if (order) parts.push(order + (dir ? "-" + dir : ""));
  if (g("genre")) parts.push("genre" + g("genre"));
  var kw = g("keywords").toLowerCase().replace(/[^a-z0-9]+/g, "-").replace(/^-+|-+$/g, "");
  if (kw) parts.push("kw-" + kw);
  ["search_avatar_id", "sea_avatar_id"].forEach(function (k) { if (g(k)) parts.push("avatar" + g(k)); });
  if (g("page")) parts.push("p" + g("page"));
  var slug = parts.length ? parts.join("-") : "default";
  if (ALLOW.indexOf(slug) < 0) slug = "default";  // RANDOM/MYUPLOADS/uncaptured -> default view
  location.replace("browse/" + slug + ".html");
})();
</script>
</head>
<body>
<p>Loading the requested listing&hellip; if you are not redirected, browse the
<a href="browse/default.html">most recent courses</a>.</p>
</body>
</html>
