<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Medidor de Nível de Água</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="style.css">
    <meta http-equiv="refresh" content="3"> 
    <style>
		* { box-sizing: border-box; }

		body {
			margin: 0;
			font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
			color: #0a2a4a;
			background: #ffffff;
			display: grid;
			place-items: center;
			min-height: 100svh;
			padding: 24px;
		}

		.wrap {
			width: 100%;
			max-width: 720px;
			text-align: center;
		}

		h1 {
			margin: 0 0 8px 0;
			font-weight: 700;
			font-size: clamp(20px, 3.6vw, 28px);
			color: #1e66d0; /* azul */
		}

		p { margin: 0 0 16px 0; color: #55708f; }

		#nivel {
			display: inline-flex;
			align-items: baseline;
			gap: 8px;
			padding: 8px 14px;
			border-radius: 10px;
			border: 1px solid #d9e7ff;
			background: #f4f9ff; /* azul claro */
			color: #1e66d0;
			font-size: clamp(40px, 8vw, 64px);
			font-weight: 800;
			line-height: 1.05;
		}

		.unit { font-size: clamp(14px, 2.6vw, 18px); color: #55708f; font-weight: 600; }

		.small { margin-top: 8px; color: #55708f; font-size: 12px; }
    </style>
</head>
<body>
	<main class="wrap">
		<h1>💧 Medidor de Nível de Água</h1>
		<p>Nível atual</p>
		<div id="nivel">
			<?php
			$arquivo = "nivel.txt";
			if(file_exists($arquivo)){
				$nivel = file_get_contents($arquivo);
				echo $nivel;
			} else {
				echo "--";
			}
			?>
			<span class="unit">cm</span>
		</div>
		<div class="small">Atualiza a cada 3s</div>
	</main>
</body>
</html>