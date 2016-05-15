<?/*
	Required data:
		$back (deactivated)
		$footer (?)
*/?>

<!--..........................................................................-->

<?php if ($area == 'XXXduvida'): ?>
	
	<hr>
	<p>Tópicos duvidosos:</p>

	<ul class="nav">
	<li><a href="/destroier">Dúvida: destróier ou destroier?</a></li>
	<li><a href="/meier">Dúvida: Méier ou Meier?</a></li>
	<li><a href="/prefixo-re">Dúvida: reescrever ou re-escrever?</a></li>
	<li><a href="/prefixo-para">Dúvida: para-lamas, para-choque, etc. levam hífen?</a></li>
	<li><a href="/dia-a-dia">Dúvida: dia-a-dia e corpo-a-corpo levam hífen?</a></li>
	</ul>

<?php endif ?>

<hr>

<table id="sitemap" class="mini">
<tr><th colspan="2">Mapa do site:</th></tr>
<tr><td>
	<ul>
	<li><a href="/">Página principal</a></li>
	<li><a href="/">Verificador Ortográfico</a></li>
	<li><a href="/acordo">Texto oficial do Acordo Ortográfico</a></li>
	<li><a href="/testes">Bateria de testes</a></li>
	</ul>
</td><td>
	<ul>
	<li><a href="/destroier">Dúvida: destróier ou destroier?</a></li>
	<li><a href="/meier">Dúvida: Méier ou Meier?</a></li>
	<li><a href="/prefixo-re">Dúvida: reescrever ou re-escrever?</a></li>
	<li><a href="/prefixo-para">Dúvida: para-lamas, para-choque, etc. levam hífen?</a></li>
	<li><a href="/dia-a-dia">Dúvida: dia-a-dia e corpo-a-corpo levam hífen?</a></li>
	</ul>
</td></tr></table>

<!-- <?= $back ?> -->

</div> <!-- contents -->
</div> <!-- main -->

<!--..........................................................................-->

<div id="footer">
	Copyright © 2009-<?php echo gmdate("Y"); ?>
	<a href="http://aurelio.net">Aurelio Marinho Jargas</a>
	<br>
	Contato:
	<a href="mailto:<?=$email_encoded?>">e-mail</a>,
	<!-- <a href="<?=$twitter?>">twitter</a>, -->
	<a href="http://aurelio.net/blog/2009/02/02/site-do-acordo-ortografico/">blog</a>
</div>

<!--..........................................................................-->

</div> <!-- wrapper -->

<!--..........................................................................-->

<?
if ($debug) {
	echo '<div class="debug">';
	echo "<h3>Prefixos cadastrados (".count($prefixos).")</h3>";
	// echo implode(" ", $prefixos);
	echo "<br>A:";echo $regex_prefixos_fim_a;
	echo "<br>E:";echo $regex_prefixos_fim_e;
	echo "<br>I:";echo $regex_prefixos_fim_i;
	echo "<br>O:";echo $regex_prefixos_fim_o;
	echo "<br>U:";echo $regex_prefixos_fim_u;
	echo "<br>B:";echo $regex_prefixos_fim_b;
	echo "<br>D:";echo $regex_prefixos_fim_d;
	echo "<br>L:";echo $regex_prefixos_fim_l;
	echo "<br>M:";echo $regex_prefixos_fim_m;
	echo "<br>N:";echo $regex_prefixos_fim_n;
	echo "<br>R:";echo $regex_prefixos_fim_r;
	echo "<br>S:";echo $regex_prefixos_fim_s;
	echo "<br>X:";echo $regex_prefixos_fim_x;
	echo "<br>CONSO:";echo $regex_prefixos_fim_consoante;
	echo "<br>VOGAL:";echo $regex_prefixos_fim_vogal;
	echo '</div>';	
}
?>

</body>
</html>
