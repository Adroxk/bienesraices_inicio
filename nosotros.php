<?php
    require 'includes/funciones.php';
    incluirTemplate('header'); ?>


    <main class="contenedor seccion seccion-ancho">
        <h1>Conoce sobre Nosotros</h1>

        <div class="contenido-nosotros">
            <div class="imagen">
                <picture>
                    <source srcset="build/img/nosotros.webp" type="image/webp">
                    <source srcset="build/img/nosotros.jpg" type="image/jpeg">
                    <img loading="lazy" src="build/img/nosotros.jpg" alt="Sobre Nosotros">
                </picture>
            </div>

            <div class="texto-nosotros">
                <blockquote>
                    25 Años de Experiencia
                </blockquote>

                <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Quae saepe,
                    vero voluptate accusamus explicabo, aliquid non qui hic doloremque sequi, porro odit
                    doloribus praesentium alias pariatur dolorum Lorem ipsum dolor sit
                    amet, consectetur adipisicing elit.
                    Possimus similique repudiandae ab alias
                    laudantium unde enim consectetur perspiciatis,
                    distinctio soluta laboriosam cupiditate. quaerat expedita corporis?</p>

                <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit.
                    Lorem ipsum dolor sit amet consectetur adipisicing elit.
                    Officiis consequuntur sapiente explicabo iste aut numquam praesentium, voluptatibus adipisci iusto
                    eos quidem delectus mollitia repellendus, nam odio obcaecati a,
                    qui asperiores! Asperiores modi quas cu</p>
            </div>
        </div>
    </main>

    <section class="contenedor seccion">
         <h1>Más sobre Nosotros</h1>

        <div class="icono-nosotros">
            <div class="icono">
                <img src="build/img/icono1.svg" alt="Incono Seguridad" loading="lazy"/>
                <h3>Seguridad</h3>
                <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. 
                    Est, veritatis eveniet ab exercitationem culpa enim architecto. 
                    Ipsa quibusdam laudantium repellendus, officiis sunt et molestiae, 
                    ducimus assumenda voluptates molestias, velit dolore.</p>
            </div>
             <div class="icono">
                <img src="build/img/icono2.svg" alt="Incono Precio" loading="lazy"/>
                <h3>Precio</h3>
                <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. 
                    Est, veritatis eveniet ab exercitationem culpa enim architecto. 
                    Ipsa quibusdam laudantium repellendus, officiis sunt et molestiae, 
                    ducimus assumenda voluptates molestias, velit dolore.</p>
            </div>
             <div class="icono">
                <img src="build/img/icono3.svg" alt="Incono Tiempo" loading="lazy"/>
                <h3>A Tiempo</h3>
                <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. 
                    Est, veritatis eveniet ab exercitationem culpa enim architecto. 
                    Ipsa quibusdam laudantium repellendus, officiis sunt et molestiae, 
                    ducimus assumenda voluptates molestias, velit dolore.</p>
            </div>
        </div>
    </section>

<?php incluirTemplate('footer') ?>