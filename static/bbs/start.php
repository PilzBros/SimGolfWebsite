<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Redirecting to the archived forum — SimGolf BBS</title>
<meta name="robots" content="noindex">
<script>
(function () {
  var q = new URLSearchParams(location.search);
  var oid = q.get('openItemID') || '';
  var did = oid.indexOf('item.') === 0 ? oid.slice(5) : oid;
  var dest = did ? '/bbs/' + encodeURIComponent(did) + '/' : '/bbs/';
  location.replace(dest);
})();
</script>
</head>
<body>
<p>Redirecting&hellip; If you are not redirected automatically, continue to
<a href="/bbs/">the SimGolf BBS</a>.</p>
</body>
</html>
