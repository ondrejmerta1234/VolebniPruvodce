<script setup>
import { Head } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
</script>

<style>

.main_container {
  background: linear-gradient(180deg, #E0EAF0 0%, #F5D1D1 50%, #E0EAF0 100%);
  width: 100%;
  font-family: Montserrat;
}

header {
  font-family: Montserrat;
  position: fixed; /* Připne header k horní části stránky */
  top: 0; /* Umístí header na vrchol */
  left: 0; /* Zarovná header vlevo */
  z-index: 1000; /* Zajistí, že header bude nad ostatním obsahem */
 width: 100%;
 height: 50px;
 background: #E0EAF0;
 padding: 12px;
 font-size: 16px;
  font-weight: 600;
  opacity: 0.7;
/*box-shadow: 0 4px 10px 5px rgba(0, 0, 0, 0.05), 0 4px 4px 0 rgba(0, 0, 0, 0.05);*/
}

footer{
  font-family: Montserrat;
  background: #E0EAF0;
  padding: 12px;
  display: flex; /* Aktivuje Flexbox */
  justify-content: space-between; /* Zarovná obsah na opačné strany (vlevo a vpravo) */
  align-items: center; /* Vertikální zarovnání na střed */
  text-align: left; /* Zarovná text uvnitř odstavců doleva */
}

h1{
  color: #404040;
text-align: center;
font-family: Montserrat;
font-size: 48px;
font-style: normal;
font-weight: 700;
line-height: normal;
}

h2{
  color: #000;
text-align: center;
font-family: Montserrat;
font-size: 24px;
font-style: normal;
font-weight: 600;
line-height: normal;
}

h3{
  color: #000;
font-family: Montserrat;
font-size: 16px;
font-style: normal;
font-weight: 600;
line-height: normal;
}

.opa {
  opacity: 0; /* Nastaví prvek na neviditelný */
  visibility: hidden; /* Zajistí, že prvek nebude interaktivní */
}
.credit{
  opacity: 0.5;
  font-size: 12px;
}

</style>

<template>
   <Head>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
  </Head>
    <div class="min-h-screen bg-gray-100">
      <header>
        <Link href="/"><p>Volební průvodce</p></Link>
      </header>
  
      <main class="main_container">
        <slot /> <!-- Zde bude obsah -->
      </main>
  
      <footer class="text-center">
        <p class="credit">Credit for icons to <br>
Freepik <br>
IconBaandar</p>
<p>
        &copy; 2025 Ondřej Merta
      </p>
      <p class="opa">invisible</p>
      </footer>
    </div>
  </template>