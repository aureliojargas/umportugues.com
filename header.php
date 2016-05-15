<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<html>

<!--..........................................................................-->

<head>
	<meta http-equiv="content-type" content="text/html; charset=utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">

	<title><? echo ($title) ? $title : "$title1 - $title2";?></title>

	<link rel="shortcut icon" href="favicon.png" type="image/png">	
	<meta http-equiv="keywords" content="acordo ortográfico, ortografia, reforma, 1990, língua portuguesa, português, corretor, corretor ortográfico, programa, ferramenta, brasil, portugal, hífen, trema, acentos, acentuação">
	<meta http-equiv="description" content="Portal do Acordo Ortográfico, com texto oficial, regras, exceções, artigos e corretor ortográfico online e gratuito.">
	
	<link rel="stylesheet" type="text/css" href="/site.css">
<? if ($area == 'marcatexto'): ?>
	<link rel="stylesheet" type="text/css" href="/marcatexto.css">
<? endif ?>
<? if ($area == 'acordo'): ?>
	<link rel="stylesheet" type="text/css" href="/acordo/acordo.css">
<? endif ?>
<? if ($area == 'index'): ?>
	<meta name="verify-v1" content="KOcRRMto/JExnviRe+G9PfHj5MIYOAzRr7HLaZ3K08Q=" />
<? endif ?>
<? if ($area == 'index' or $area == 'marcatexto'): ?>

	<script type="text/javascript">
	function carregaExemplo(nr){
		var txt;
		if (nr == 1) { txt = '<?= $texto_padrao ?>'; }
		else         { txt = '<?= $texto_duvidas ?>'; }
		document.getElementById('texto').value = txt;
	}
	function checkSize(){
		if (document.getElementById('texto').value.length > <?= $max_input ?>) {
			alert("Texto muito extenso, ultrapassou o limite máximo de <?= $max_input ?> caracteres.");
			return false;
		}
		return true;
	}
	</script>
<? endif ?>
<? if ($area2 == 'novatec'): ?>
	<script type="text/javascript">
	function checkSize(){ return true; }
	</script>
<? endif ?>


<? if ($analytics): ?>
	<!-- AdSense tracking at Analytics -->
	<script>window.google_analytics_uacct = "UA-280222-10";</script>
	<script type="text/javascript">

	  var _gaq = _gaq || [];
	  _gaq.push(['_setAccount', 'UA-280222-10']);
	  _gaq.push(['_trackPageview']);
	  _gaq.push(['_trackPageLoadTime']);

	  (function() {
	    var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
	    ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
	    var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
	  })();

	</script>
<? else: ?>
	<h1><u>/!\</u> ANALYTICS DESLIGADO <u>/!\</u></h1>
<? endif ?>

<?php // AdSense Page-level ads (mobile) ?>
<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
<script>
  (adsbygoogle = window.adsbygoogle || []).push({
    google_ad_client: "ca-pub-0009608813278754",
    enable_page_level_ads: true
  });
</script>

</head>

<!--..........................................................................-->

<body<?= ($debug) ? " bgcolor='#FF8000'" : "" ?>>

<div id="wrapper">

<?
	//// Deactivated in 2016-05-15, it breaks mobile layout
	// if ($adsense) {
	// 	require("ads-hlink.html");
	// } else {
	// 	echo '<h1><u>/!\</u> ADSENSE DESLIGADO <u>/!\</u></h1>';
	// }
?>

<div id="main">

<!--..........................................................................-->

<div id="header">
	<h1><a href="/"><?= $title1 ?></a></h1>
	<h2><a href="/"><?= $title2 ?></a></h2>
</div>

<!--..........................................................................-->

<div id="contents">

<!--..........................................................................-->

