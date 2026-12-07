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
  var ALLOW = ["avatar10041910","avatar10044577","avatar10058792","avatar10096051","avatar10135315","avatar10159352","avatar10467438","avatar10580188","avatar10648419","avatar10675432","avatar10707832","avatar10888763","avatar10914811","avatar11054299","avatar11097905","avatar11163022","avatar11462125","avatar11480049","avatar117400","avatar129233","avatar141858","avatar1532810","avatar1566243","avatar158266","avatar1939111","avatar2034640","avatar226813","avatar2357926","avatar235852","avatar2395267","avatar2417345","avatar243772","avatar2752724","avatar275903","avatar283121","avatar3484548","avatar369204","avatar38125","avatar387327","avatar4429230","avatar4433382","avatar4598134","avatar4637345","avatar4795487","avatar50069","avatar5489238","avatar5646879","avatar5752764","avatar5764548","avatar5767756","avatar5774117","avatar5774914","avatar5788926","avatar5795117","avatar5802246","avatar5824969","avatar5831642","avatar5847958","avatar5857339","avatar5859413","avatar5872044","avatar5884264","avatar5891174","avatar5902673","avatar5918565","avatar5928308","avatar5942731","avatar5951959","avatar5966413","avatar5982211","avatar6012268","avatar6032149","avatar6040840","avatar6051967","avatar6067470","avatar6095740","avatar6158838","avatar6187622","avatar6206600","avatar6249676","avatar6266192","avatar6267643","avatar6267902","avatar6312860","avatar6315086","avatar6371863","avatar6384570","avatar6402320","avatar6411993","avatar6441252","avatar6483346","avatar6509950","avatar6512234","avatar6512957","avatar656726","avatar6567650","avatar6576493","avatar6604333","avatar6604727","avatar6608828","avatar6680933","avatar6685688","avatar6698227","avatar6717297","avatar6747120","avatar6755450","avatar6757574","avatar6864141","avatar6882682","avatar6910585","avatar6928237","avatar6946931","avatar6966938","avatar6992427","avatar6993221","avatar7004221","avatar7115525","avatar7163064","avatar7195917","avatar7198945","avatar7200170","avatar7201099","avatar7207846","avatar7224334","avatar7224494","avatar7224665","avatar7258694","avatar7269320","avatar7274293","avatar7279806","avatar7290694","avatar7292216","avatar7294861","avatar7320796","avatar734097","avatar7359922","avatar7362853","avatar7369965","avatar7409230","avatar7434545","avatar7435993","avatar7487569","avatar7528259","avatar7532565","avatar7548180","avatar842971","avatar8616830","avatar8801716","avatar9019574","avatar9250930","avatar9271945","avatar9297759","avatar9305848","avatar9408750","avatar9423199","avatar9457683","avatar9581052","avatar9583161","avatar9776432","avatar9795702","avatar9799763","avatar9836164","avatar98593","avatar9879205","avatar9903416","avatar9927765","avatar9941144","creation_date-desc","creation_date-desc-genreA","creation_date-desc-genreC","creation_date-desc-genreF","creation_date-desc-genreG","creation_date-desc-genreH","creation_date-desc-genreL","creation_date-desc-genreM","creation_date-desc-genreP","creation_date-desc-genreR","creation_date-desc-genreS","creation_date-desc-genrex","default","download_count-desc"];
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
<a href="browse/default.html">most recent stories</a>.</p>
</body>
</html>
