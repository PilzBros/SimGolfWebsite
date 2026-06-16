<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Redirecting to the archived thread — SimGolf BBS</title>
<meta name="robots" content="noindex">
<script>
(function () {
  var q = new URLSearchParams(location.search);
  var tid = q.get('threadID');
  var did = q.get('directoryID');
  var dest = '/bbs/';
  if (tid && did) dest = '/bbs/' + encodeURIComponent(did) + '/' + encodeURIComponent(tid) + '/';
  else if (did) dest = '/bbs/' + encodeURIComponent(did) + '/';
  location.replace(dest);
})();
</script>
</head>
<body>
<p>Redirecting&hellip; If you are not redirected automatically, continue to
<a href="/bbs/">the SimGolf BBS</a>.</p>
</body>
</html>
