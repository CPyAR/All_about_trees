<?php
require(MASTER_ROOT . 'src/partials/head.php');
?>
<?php
require(MASTER_ROOT . 'src/partials/nav.php');
?>
<?php
require(MASTER_ROOT . 'src/partials/header.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Document</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <script src="../assets/js/color-modes.js"></script>
    <link href="../assets/dist/css/bootstrap.min.css" rel="stylesheet" />
    <meta name="theme-color" content="#712cf9" />
    <style>
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
      }
      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }
      .b-example-divider {
        width: 100%;
        height: 3rem;
        background-color: #0000001a;
        border: solid rgba(0, 0, 0, 0.15);
        border-width: 1px 0;
        box-shadow:
          inset 0 0.5em 1.5em #0000001a,
          inset 0 0.125em 0.5em #00000026;
      }
      .b-example-vr {
        flex-shrink: 0;
        width: 1.5rem;
        height: 100vh;
      }
      .bi {
        vertical-align: -0.125em;
        fill: currentColor;
      }
      .nav-scroller {
        position: relative;
        z-index: 2;
        height: 2.75rem;
        overflow-y: hidden;
      }
      .nav-scroller .nav {
        display: flex;
        flex-wrap: nowrap;
        padding-bottom: 1rem;
        margin-top: -1px;
        overflow-x: auto;
        text-align: center;
        white-space: nowrap;
        -webkit-overflow-scrolling: touch;
      }
      .btn-bd-primary {
        --bd-violet-bg: #712cf9;
        --bd-violet-rgb: 112.520718, 44.062154, 249.437846;
        --bs-btn-font-weight: 600;
        --bs-btn-color: var(--bs-white);
        --bs-btn-bg: var(--bd-violet-bg);
        --bs-btn-border-color: var(--bd-violet-bg);
        --bs-btn-hover-color: var(--bs-white);
        --bs-btn-hover-bg: #6528e0;
        --bs-btn-hover-border-color: #6528e0;
        --bs-btn-focus-shadow-rgb: var(--bd-violet-rgb);
        --bs-btn-active-color: var(--bs-btn-hover-color);
        --bs-btn-active-bg: #5a23c8;
        --bs-btn-active-border-color: #5a23c8;
      }
      .bd-mode-toggle {
        z-index: 1500;
      }
      .bd-mode-toggle .bi {
        width: 1em;
        height: 1em;
      }
      .bd-mode-toggle .dropdown-menu .active .bi {
        display: block !important;
      }
    </style>
    <style>
    /* Fundo escurecido */
    .popup-bg {
        display: none;
        position: fixed; /* garante que fica acima e trava na tela */
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        background: rgba(0,0,0,0.6);
        justify-content: center;
        align-items: center;

        z-index: 9999; /* força ficar à frente de tudo */
    }

    /* Caixa do popup */
    .popup-box {
        background: #fff;
        padding: 20px; 
        width: 750px;
        border-radius: 8px;
        text-align: center;
        z-index: 10000; /* extra garantia */
        position: relative;
    }

    .popup-box img {
        width: 100%;
        border-radius: 5px;
        margin-bottom: 10px;
    }

    .close-btn {
        margin-top: 10px;
        cursor: pointer;
        padding: 6px 15px;
        background: #333;
        color: #fff;
        border: none;
        border-radius: 5px;
    }
    </style>
    <style>
      /* Miniaturas */
      .foto {
          width: 100%;
          cursor: pointer;
          transition: transform 0.2s;
      }

      .foto:hover {
          transform: scale(1.05);
          border-radius: 5px;
      }

      /* Fundo escuro */
      #lightbox {
          display: none;
          position: fixed;
          top: 0;
          left: 0;
          width: 100%;
          height: 100%;
          background: rgba(0, 0, 0, 0.5);
          justify-content: center;
          align-items: center;
          z-index: 9999;
      }

      /* Imagem grande */
      #lightbox img {
          max-width: 90%;
          max-height: 90%;
          border-radius: 5px;
      }
    </style>
    <style>
      /* Galeria dentro do popup */
      .gallery {
          display: grid;
          grid-template-columns: repeat(2, 1fr); /* 2 colunas */
          gap: 10px;
      }

      .gallery-img {
          width: 100%;
          border-radius: 6px;
          cursor: pointer;
          transition: transform .2s;
      }
    </style>
</head>
<body>
    <div>
        <h1>Album das árvores</h1><br>
    </div>
    <main>
      
      <div id="lightbox" onclick="fecharLightbox()">
        <img id="lightbox-img">
      </div>

      <script>
        function abrirLightbox(src) {
            document.getElementById("lightbox-img").src = src;
            document.getElementById("lightbox").style.display = "flex";
        }
        function fecharLightbox() {
            document.getElementById("lightbox").style.display = "none";
        }
      </script>

      <script>
        function abrirPopup(id) {
            const popup = document.getElementById(id);
            if (popup) popup.style.display = "flex";
        }
        function fecharPopup(id) {
            const popup = document.getElementById(id);
            if (popup) popup.style.display = "none";
        }
      </script>
      <div class="album py-5 bg-body-tertiary">
        <div class="container">
          <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
            <div class="col">
              <div class="card shadow-sm">
                <title>Placeholder</title>
                <img src="image/arvores/Azevinho/p.jpg" class="foto" onclick="abrirLightbox(this.src)">
                <div class="card-body">
                  <h5>Azevinho</h5>
                  <p class="card-text">
                    Família: Aquifoliaceae <br>
                    Localização: 8º 37’ 04" N 41º13’59" NE
                  </p>
                  <div
                    class="d-flex justify-content-between align-items-center"
                  >
                    <div class="btn-group">
                      <button type="button" class="btn btn-light mb-3 btn-sm" onclick="abrirPopup('popupaze1')">Obs</button>
                      <button type="button" class="btn btn-light mb-3 btn-sm" onclick="abrirPopup('popupaze2')">Fotos</button>
                    </div>
                    <div class="popup-bg" id="popupaze1">
                      <div class="popup-box">
                        <p>Espécie dióica (com indivíduos masculinos e femininos); Espécie protegida</p>
                        <button class="close-btn" onclick="fecharPopup('popupaze1')">Fechar</button>
                      </div>
                    </div>
                    <div class="popup-bg" id="popupaze2">
                        <div class="popup-box">
                            <div class="gallery">
                                <img src="image/arvores/Azevinho/1.jpg" class="gallery-img" alt="...">
                                <img src="image/arvores/Azevinho/2.jpg" class="gallery-img" alt="...">
                            </div>
                            <button class="close-btn" onclick="fecharPopup('popupaze2')">Fechar</button>
                        </div>
                    </div>

                    <small class="text-body-secondary"></small>
                  </div>
                </div>
              </div>
            </div>
            <div class="col">
              <div class="card shadow-sm">
                <title>Placeholder</title>
                <img src="image/arvores/Faia/p.jpg" class="foto" alt="..." onclick="abrirLightbox(this.src)">
                <div class="card-body">
                  <h5>Faia europeia</h5>
                  <p class="card-text">
                    Família: Fagaceae <br>
                    Localização: 8º 37’03’’N41º13’59´NE
                  </p>
                  <div
                    class="d-flex justify-content-between align-items-center"
                  >
                    <div class="btn-group">
                      <button type="button" class="btn btn-light mb-3 btn-sm" onclick="abrirPopup('popupfaia1')">Obs</button>
                      <button type="button" class="btn btn-light mb-3 btn-sm" onclick="abrirPopup('popupfaia2')">Fotos</button>
                    </div>

                    <div class="popup-bg" id="popupfaia1">
                      <div class="popup-box">
                        <p>Angiospérmica, Alóctone; Caducifólia</p>
                        <button class="close-btn" onclick="fecharPopup('popupfaia1')">Fechar</button>
                      </div>
                    </div>
                    <div class="popup-bg" id="popupfaia2">
                      <div class="popup-box">
                        <div class="gallery">
                          <img src="image/arvores/Faia/2.jpg" class="img-fluid" alt="...">
                          <img src="image/arvores/Faia/3.jpg" class="img-fluid" alt="...">
                          <img src="image/arvores/Faia/4.jpg" class="img-fluid" alt="..."> 
                          <img src="image/arvores/Faia/5.jpg" class="img-fluid" alt="...">                               
                        </div>
                        <button class="close-btn" onclick="fecharPopup('popupfaia2')">Fechar</button>
                      </div>
                    </div>

                    <small class="text-body-secondary"></small>
                  </div>
                </div>
              </div>
            </div>
            <div class="col">
              <div class="card shadow-sm">
                <title>Placeholder</title>
                <img src="image/arvores/Loureiro/p.jpg" class="foto" alt="..." onclick="abrirLightbox(this.src)">
                <div class="card-body">
                  <h5>Loureiro</h5>
                  <p class="card-text">
                    Família: Lauraceae <br>
                    Localização: 8º 37’01’’N41º13’59’’NE
                  </p>
                  <div
                    class="d-flex justify-content-between align-items-center"
                  >
                    <div class="btn-group">
                      <button type="button" class="btn btn-light mb-3 btn-sm" onclick="abrirPopup('popuplou1')">Obs</button>
                      <button type="button" class="btn btn-light mb-3 btn-sm" onclick="abrirPopup('popuplou2')">Fotos</button>
                    </div>

                    <div class="popup-bg" id="popuplou1">
                      <div class="popup-box">
                        <p>Espécie dióica; Autóctone, Perenifólia </p>
                        <button type="button" class="close-btn" onclick="fecharPopup('popuplou1')">Fechar</button>
                      </div>
                    </div>
                    <div class="popup-bg" id="popuplou2">
                      <div class="popup-box">
                        <div class="gallery">
                          <img src="image/arvores/Loureiro/1.jpg" class="img-fluid" alt="...">
                          <img src="image/arvores/Loureiro/2.jpg" class="img-fluid" alt="...">                                
                        </div>
                        <button type="button" class="close-btn" onclick="fecharPopup('popuplou2')">Fechar</button>
                      </div>
                    </div>

                    <small class="text-body-secondary"></small>
                  </div>
                </div>
              </div>
            </div>
            <div class="col">
              <div class="card shadow-sm">
                <title>Placeholder</title>
                <img src="image/arvores/Ginkgo/p.jpg" class="foto" alt="..." onclick="abrirLightbox(this.src)">
                <div class="card-body">
                  <h5>Ginkgo</h5>
                  <p class="card-text">
                    Família: Ginkgoaceae <br>
                    Localização: 8º 37’01’’N41º13’58’’NE
                  </p>
                  <div
                    class="d-flex justify-content-between align-items-center"
                  >
                    <div class="btn-group">
                      <button type="button" class="btn btn-light mb-3 btn-sm" onclick="abrirPopup('popupginkgo1')">Obs</button>
                      <button type="button" class="btn btn-light mb-3 btn-sm" onclick="abrirPopup('popupginkgo2')">Fotos</button>
                    </div>

                    <div class="popup-bg" id="popupginkgo1">
                      <div class="popup-box">
                        <p>Espécie dióica; Caducifólia</p>
                        <button type="button" class="close-btn" onclick="fecharPopup('popupginkgo1')">Fechar</button>
                      </div>
                    </div>
                    <div class="popup-bg" id="popupginkgo2">
                      <div class="popup-box">
                        <div class="gallery">
                          <img src="image/arvores/Ginkgo/2.jpg" class="img-fluid" alt="...">    
                          <img src="image/arvores/Ginkgo/3.jpg" class="img-fluid" alt="..."> 
                          <img src="image/arvores/Ginkgo/4.jpg" class="img-fluid" alt="..."> 
                          <img src="image/arvores/Ginkgo/5.jpg" class="img-fluid" alt="...">                         
                        </div>
                        <button type="button" class="close-btn" onclick="fecharPopup('popupginkgo2')">Fechar</button>
                      </div>
                    </div>

                    <small class="text-body-secondary"></small>
                  </div>
                </div>
              </div>
            </div>
            <div class="col">
              <div class="card shadow-sm">
                <title>Placeholder</title>
                <img src="image/arvores/Freixo/p.jpg" class="foto" alt="..." onclick="abrirLightbox(this.src)">
                <div class="card-body">
                  <h5>Freixo Comum</h5>
                  <p class="card-text">
                    Família: Oleaceae <br>
                    Localização: 8º 37’ 03’’N41º13’57’’NE
                  </p>
                  <div
                    class="d-flex justify-content-between align-items-center"
                  >
                    <div class="btn-group">
                      <button type="button" class="btn btn-light mb-3 btn-sm" onclick="abrirPopup('popupfreixo1')">Obs</button>
                      <button type="button" class="btn btn-light mb-3 btn-sm" onclick="abrirPopup('popupfreixo2')">Fotos</button>
                    </div>

                    <div class="popup-bg" id="popupfreixo1">
                      <div class="popup-box">
                        <p>Caducifólia, típica de zonas ribeirinhas</p>
                        <button type="button" class="close-btn" onclick="fecharPopup('popupfreixo1')">Fechar</button>
                      </div>
                    </div>
                    <div class="popup-bg" id="popupfreixo2">
                      <div class="popup-box">
                        <div class="gallery">
                          <img src="image/arvores/Freixo/2.jpg" class="img-fluid" alt="...">
                          <img src="image/arvores/Freixo/3.jpg" class="img-fluid" alt="...">
                          <img src="image/arvores/Freixo/4.jpg" class="img-fluid" alt="...">                              
                        </div>
                        <button type="button" class="close-btn" onclick="fecharPopup('popupfreixo2')">Fechar</button>
                      </div>
                    </div>

                    <small class="text-body-secondary"></small>
                  </div>
                </div>
              </div>
            </div>
            <div class="col">
              <div class="card shadow-sm">
                <title>Placeholder</title>
                <img src="image/arvores/Eucalipto/p.jpg" class="foto" alt="..." onclick="abrirLightbox(this.src)">
                <div class="card-body">
                  <h5>Eucalipto de flor-vermelha</h5>
                  <p class="card-text">
                    Família: Myrtaceae <br>
                    Localização: 8º 37’ 02’’N41º13’56’’NE
                  </p>
                  <div
                    class="d-flex justify-content-between align-items-center"
                  >
                    <div class="btn-group">
                      <button type="button" class="btn btn-light mb-3 btn-sm" onclick="abrirPopup('popupeuca1')">Obs</button>
                      <button type="button" class="btn btn-light mb-3 btn-sm" onclick="abrirPopup('popupeuca2')">Fotos</button>
                    </div>

                    <div class="popup-bg" id="popupeuca1">
                      <div class="popup-box">
                        <p> É  um eucalipto ornamental; origem Austrália</p>
                        <button type="button" class="close-btn" onclick="fecharPopup('popupeuca1')">Fechar</button>
                      </div>
                    </div>
                    <div class="popup-bg" id="popupeuca2">
                      <div class="popup-box">
                        <div class="gallery">
                          <img src="image/arvores/Eucalipto/2.jpg" class="img-fluid" alt="...">
                          <img src="image/arvores/Eucalipto/3.jpg" class="img-fluid" alt="...">                                
                        </div>
                        <button type="button" class="close-btn" onclick="fecharPopup('popupeuca2')">Fechar</button>
                      </div>
                    </div>

                    <small class="text-body-secondary"></small>
                  </div>
                </div>
              </div>
            </div>
            <div class="col">
              <div class="card shadow-sm">
                <title>Placeholder</title>
                <img src="image/arvores/Choupo/p.jpg" class="foto" alt="..." onclick="abrirLightbox(this.src)">
                <div class="card-body">
                  <h5>Choupo negro</h5>
                  <p class="card-text">
                    Família: Salicaceae <br>
                    Localização: 8º 37’ 01’’N41º13’56’’NE
                  </p>
                  <div
                    class="d-flex justify-content-between align-items-center"
                  >
                    <div class="btn-group">
                      <button type="button" class="btn btn-light mb-3 btn-sm" onclick="abrirPopup('popupchoupo1')">Obs</button>
                      <button type="button" class="btn btn-light mb-3 btn-sm" onclick="abrirPopup('popupchoupo2')">Fotos</button>
                    </div>

                    <div class="popup-bg" id="popupchoupo1">
                      <div class="popup-box">
                        <p>Caducifólia, é uma variedade</p>
                        <button type="button" class="close-btn" onclick="fecharPopup('popupchoupo1')">Fechar</button>
                      </div>
                    </div>
                    <div class="popup-bg" id="popupchoupo2">
                      <div class="popup-box">
                        <div class="gallery">
                          <img src="image/arvores/Choupo/2.jpg" class="img-fluid" alt="...">
                          <img src="image/arvores/Choupo/3.jpg" class="img-fluid" alt="...">
                          <img src="image/arvores/Choupo/4.jpg" class="img-fluid" alt="..."> 
                          <img src="image/arvores/Choupo/5.jpg" class="img-fluid" alt="...">                                 
                        </div>
                        <button type="button" class="close-btn" onclick="fecharPopup('popupchoupo2')">Fechar</button>
                      </div>
                    </div>

                    <small class="text-body-secondary"></small>
                  </div>
                </div>
              </div>
            </div>
            <div class="col">
              <div class="card shadow-sm">
                <title>Placeholder</title>
                <img src="image/arvores/Cerejeira/p.jpg" class="foto" alt="..." onclick="abrirLightbox(this.src)">
                <div class="card-body">
                  <h5>Cerejeira brava</h5>
                  <p class="card-text">
                    Família: Rosaceae <br>
                    Localização: 8º 37’ 00’’N41º13’56’’NE
                  </p>
                  <div
                    class="d-flex justify-content-between align-items-center"
                  >
                    <div class="btn-group">
                      <button type="button" class="btn btn-light mb-3 btn-sm" onclick="abrirPopup('popupcerejeira1')">Obs</button>
                      <button type="button" class="btn btn-light mb-3 btn-sm" onclick="abrirPopup('popupcerejeira2')">Fotos</button>
                    </div>

                    <div class="popup-bg" id="popupcerejeira1">
                      <div class="popup-box">
                        <p>Caducifólia,</p>
                        <button type="button" class="close-btn" onclick="fecharPopup('popupcerejeira1')">Fechar</button>
                      </div>
                    </div>
                    <div class="popup-bg" id="popupcerejeira2">
                      <div class="popup-box">
                        <div class="gallery">
                          <img src="image/arvores/Cerejeira/2.jpg" class="img-fluid" alt="...">
                          <img src="image/arvores/Cerejeira/3.jpg" class="img-fluid" alt="...">
                          <img src="image/arvores/Cerejeira/4.jpg" class="img-fluid" alt="..."> 
                          <img src="image/arvores/Cerejeira/5.jpg" class="img-fluid" alt="...">                                  
                        </div>
                        <button type="button" class="close-btn" onclick="fecharPopup('popupcerejeira2')">Fechar</button>
                      </div>
                    </div>

                    <small class="text-body-secondary"></small>
                  </div>
                </div>
              </div>
            </div>
            <div class="col">
              <div class="card shadow-sm">
                <title>Placeholder</title>
                <img src="image/arvores/Medronheiro/p.jpg" class="foto" alt="..." onclick="abrirLightbox(this.src)">
                <div class="card-body">
                  <h5>Medronheiro</h5>
                  <p class="card-text">
                    Família: Ericaceae <br>
                    Localização: 8º 37’ 00’’N41ºº13´56’’NE
                  </p>
                  <div
                    class="d-flex justify-content-between align-items-center"
                  >
                    <div class="btn-group">
                      <button type="button" class="btn btn-light mb-3 btn-sm" onclick="abrirPopup('popupmedro1')">Obs</button>
                      <button type="button" class="btn btn-light mb-3 btn-sm" onclick="abrirPopup('popupmedro2')">Fotos</button>
                    </div>

                    <div class="popup-bg" id="popupmedro1">
                      <div class="popup-box">
                        <p>Perenifólia, comum em Portugal, os  frutos são usados para produzir aguardente. O nome unedo pode vir do latim unum edo — “como apenas um” — porque, segundo Plínio, o sabor forte não convida a comer muitos frutos de seguida.</p>
                        <button type="button" class="close-btn" onclick="fecharPopup('popupmedro1')">Fechar</button>
                      </div>
                    </div>
                    <div class="popup-bg" id="popupmedro2">
                      <div class="popup-box">
                        <div class="gallery">
                          <img src="image/arvores/Medronheiro/2.jpg" class="img-fluid" alt="...">
                          <img src="image/arvores/Medronheiro/3.jpg" class="img-fluid" alt="...">
                          <img src="image/arvores/Medronheiro/4.jpg" class="img-fluid" alt="...">     
                          <img src="image/arvores/Medronheiro/5.jpg" class="img-fluid" alt="...">                           
                        </div>
                        <button type="button" class="close-btn" onclick="fecharPopup('popupmedro2')">Fechar</button>
                      </div>
                    </div>

                    <small class="text-body-secondary"></small>
                  </div>
                </div>
              </div>
            </div>
            <div class="col">
              <div class="card shadow-sm">
                <title>Placeholder</title>
                <img src="image/arvores/Fiteira/p.jpg" class="foto" alt="..." onclick="abrirLightbox(this.src)">
                <div class="card-body">
                  <h5>Fiteira</h5>
                  <p class="card-text">
                    Família: Asparagaceae <br>
                    Localização: 8º 37’ 07’’N41º13’58’’NE
                  </p>
                  <div
                    class="d-flex justify-content-between align-items-center"
                  >
                    <div class="btn-group">
                      <button type="button" class="btn btn-light mb-3 btn-sm" onclick="abrirPopup('popupfite1')">Obs</button>
                      <button type="button" class="btn btn-light mb-3 btn-sm" onclick="abrirPopup('popupfite2')">Fotos</button>
                    </div>

                    <div class="popup-bg" id="popupfite1">
                      <div class="popup-box">
                        <p> Perenifólia, endémica da Nova Zelândia.</p>
                        <button type="button" class="close-btn" onclick="fecharPopup('popupfite1')">Fechar</button>
                      </div>
                    </div>
                    <div class="popup-bg" id="popupfite2">
                      <div class="popup-box">
                        <div class="gallery">
                          <img src="image/arvores/Fiteira/2.jpg" class="img-fluid" alt="...">
                          <img src="image/arvores/Fiteira/3.jpg" class="img-fluid" alt="...">                                
                        </div>
                        <button type="button" class="close-btn" onclick="fecharPopup('popupfite2')">Fechar</button>
                      </div>
                    </div>

                    <small class="text-body-secondary"></small>
                  </div>
                </div>
              </div>
            </div>
            <div class="col">
              <div class="card shadow-sm">
                <title>Placeholder</title>
                <img src="image/arvores/Liquidambar/p.jpg" class="foto" alt="..." onclick="abrirLightbox(this.src)">
                <div class="card-body">
                  <h5>Liquidambar</h5>
                  <p class="card-text">
                    Família: Altingiaceae <br>
                    Localização: 8º 37’06’’N41º13’58’’NE
                  </p>
                  <div
                    class="d-flex justify-content-between align-items-center"
                  >
                    <div class="btn-group">
                      <button type="button" class="btn btn-light mb-3 btn-sm" onclick="abrirPopup('popupliqui1')">Obs</button>
                      <button type="button" class="btn btn-light mb-3 btn-sm" onclick="abrirPopup('popupliqui2')">Fotos</button>
                    </div>

                    <div class="popup-bg" id="popupliqui1">
                      <div class="popup-box">
                        <p>Caducifólia, Alóctone o nome Liquidambar significa “âmbar líquido”, refere-se à resina perfumada que exsuda da casca</p>
                        <button type="button" class="close-btn" onclick="fecharPopup('popupliqui1')">Fechar</button>
                      </div>
                    </div>
                    <div class="popup-bg" id="popupliqui2">
                      <div class="popup-box">
                        <div class="gallery">
                          <img src="image/arvores/Liquidambar/2.jpg" class="img-fluid" alt="...">
                          <img src="image/arvores/Liquidambar/3.jpg" class="img-fluid" alt="...">
                          <img src="image/arvores/Liquidambar/4.jpg" class="img-fluid" alt="...">
                          <img src="image/arvores/Liquidambar/5.jpg" class="img-fluid" alt="..."> 
                          <!--<video width="350" controls autoplay muted loop class="gallery-img"> <source src="image/arvores/Liquidambar/m.MOV"> </video>  -->                            
                        </div>
                        <button type="button" class="close-btn" onclick="fecharPopup('popupliqui2')">Fechar</button>
                      </div>
                    </div>

                    <small class="text-body-secondary"></small>
                  </div>
                </div>
              </div>
            </div>
            
          </div>
        </div>
      </div>
</body>
</html>

<?php
require(MASTER_ROOT . 'src/partials/footer.php');
?>
