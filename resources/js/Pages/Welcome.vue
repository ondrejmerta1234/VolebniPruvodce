<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
</script>

<style scoped>

.opening{
  margin-top: 100px;
  padding: 20px;
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
}
.opening p
{
  color: #000;
text-align: center;
font-family: Montserrat;
font-size: 12px;
font-style: normal;
font-weight: 400;
line-height: normal;
width: 300px;
}
.opening > * {
  margin: 12px; 
}
.link{
 padding: 6px 32px;
flex-shrink: 0;
border-radius: 10px;
color: black;
opacity: 1;
background: rgba(232, 232, 232, 0.80);
box-shadow: 0 4px 10px 5px rgba(0, 0, 0, 0.25), 0 4px 4px 0 rgba(0, 0, 0, 0.25);
font-weight: bold;
margin: 0 auto;
margin-top: 12px;
}

.parties{
  display: grid;
  grid-template-columns: 50% 50%; /* Dva sloupce stejné šířky */
  gap: 16px; /* Mezera mezi sloupci */
  width: 80%;
  justify-items: center; /* Horizontální zarovnání obsahu na střed */
  text-align: left !important;
}
.parties h2{
  text-align: left;
}
.parties h1{
  text-align: left;
  color: black;
}
.grid-item:first-child {
  height: fit-content;
  margin-top: 0;
}

.grid-item:last-child {
  height: fit-content;
  margin-top: 20%;
}

.grid-item:first-child > * {
  margin-top: 60px;
}

.grid-item:last-child > * {
  margin-top: 60px; /* Posun dolů o 40px */
}

.div2 .grid-item:first-child > * {
  margin-top: 100px;
}


.div2 .grid-item:last-child > * {
  margin-top: 100px; /* Posun dolů o 40px */
}

.div2{
  padding-bottom: 100px;
}

.party
{
  border-radius: 20px;
  box-shadow: 0 4px 10px 5px rgba(0, 0, 0, 0.25);
  padding: 16px 30px;
height: fit-content;
flex-shrink: 0;
text-align: left;
position: relative;
width: 60%;
margin: auto;
}

.party p
{
  text-align: left;
  width: 100%;
  margin-top: 12px;
  font-family: Montserrat;
font-size: 12px;
font-style: normal;
font-weight: 400;
}
.vol_prg{
  margin-top: 12px;
}

.SPOLU{
  background: rgba(255, 114, 6, 0.38);
}
.STAN{
  background: rgba(215, 32, 121, 0.38);
}
.STACILO{
  background: rgba(236, 109, 109, 0.38);
}
.MOTORISTE{
  background: rgba(101, 173, 241, 0.38);
}
.PIRATI{
  background: rgba(231, 227, 118, 0.38);
}
.SPD{
  background: rgba(98, 194, 231, 0.38);
}
.PRISAHA
{
  background: rgba(150, 217, 243, 0.38);
}
.ANO
{
  background: rgba(215, 233, 240, 0.45);
}

.opening img{
  width: 150px;
  opacity: 0.5;
}
.img1{
  position: absolute;
  top: 240px;
  right: 200px;
  transform: rotate(-43deg);
}
.img3{
  position: absolute;
  top: 240px;
  left: 200px;
  transform: rotate(43deg);
}
.img2{
  position: absolute;
  top: 800px;
  left: 150px;
  transform: rotate(-25deg);
}
.img4{
  position: absolute;
  top: 1000px;
  right: 150px;
  transform: rotate(25deg);
}


@media (max-width: 1000px) {
  .img1{
    display: none;
  }
  .img3{
    display: none;
  }
  .parties{
    width: 100%;
    gap: 0px; /* Mezera mezi sloupci */

  }
  .div2{
    width: 80%;
    gap: 16px; /* Mezera mezi sloupci */
  }
}
@media (max-width: 700px) {
  .parties{
    grid-template-columns: 100%; /* Jeden sloupec */
 
  }
  .div2{
    width: 80%;
    gap: 16px; /* Mezera mezi sloupci */
  }
  .grid-item:last-child {
    margin-top: 0;
  }


}

</style>


<template>
    <AppLayout>
    <div class="flex flex-col justify-center items-center" >
      <div class="opening">
      <h1>Volební Průvodce</h1>
      <h2>Volby do Poslanecké sněmovny 🇨🇿 2025</h2>
      <p>Volební průvodce vám ukáže, jak se vaše názory shodují s českými stranami a zároveň vaši pozici na politickém kompasu. Stačí odpovědět na pár otázek a hned uvidíte výsledky.</p>
      <Link href="/form" class="link">
        Vyplnit
      </Link>
    
      <img class="img1" src="/images/ballot.png" alt="hands"/>
      <img class="img3" src="/images/raise-hand.png" alt="hands"/>
      </div>


      <div class="parties">
      <div class="grid-item">
        <div class="party ANO">
          <h3>ANO 2011</h3>
          <p>
            ANO 2011 je politické hnutí vedené Andrejem Babišem, založené v roce 2011. Strana se profiluje jako pro-obyvatelská, pragmatická a orientovaná na efektivní řízení státu, s důrazem na ekonomickou stabilitu a podnikatelské prostředí. V programových otázkách často klade důraz na nižší byrokracii, podporu podnikání a veřejné služby.
          </p>
          <a href="https://www.anobudelip.cz/file/edee/ke-stazeni/volebni-program-2025.pdf"><h3 class="vol_prg">Volební program ⮕</h3></a>
        </div>
        <div class="party STAN">
          <h3>STAN</h3>
          <p>
            Jejich program se zaměřuje na zodpovědné hospodaření, kvalitní veřejné služby a proevropskou orientaci .
            STAN se profiluje jako středopravicová strana s důrazem na efektivitu státní správy, digitální transformaci a ochranu životního prostředí.
          </p>
          <a href="https://www.starostove.cz/dobry-program-detailne"><h3 class="vol_prg">Volební program ⮕</h3></a>
        </div>
        <div class="party STACILO">
          <h3>STAČILO!</h3>
          <p>
            STAČILO! je levicové a národně orientované hnutí vedené Kateřinou Konečnou. Hnutí se profiluje jako alternativa k tradičním stranám, podporuje ekonomickou suverenitu, ochranu tradičních hodnot, sociální podporu a kritiku EU a NATO. Dále prosazuje restriktivní migrační politiku a podporu partnerství s vybranými státy mimo EU - především Rusko a Čínu
          </p>
          <a href="https://www.stacilo.cz/wp-content/uploads/2025/04/stacilo-politicka-deklarace.pdf"><h3 class="vol_prg">Volební program ⮕</h3></a>
        </div>
        <div class="party MOTORISTE">
          <h3>MOTORISTÉ SOBĚ</h3>
          <p>
            Motoristé sobě je pravicová strana, která se zaměřuje na ochranu práv motoristů, zjednodušení byrokracie a nižší daně. Hnutí je protiimigrační, euroskeptické a konzervativní a zároveň podporuje reformy ve školství, zdravotnictví a důchodovém systému.
          </p>
          <a href="https://motoristesobe.cz/program2025"><h3 class="vol_prg">Volební program ⮕</h3></a>
        </div>
    </div>
    <div class="grid-item">
      <div class="party SPOLU">
          <h3>SPOLU</h3>
          <p>
            SPOLU je volební koalice složená z ODS, KDU-ČSL a TOP 09. Koalice se profiluje jako proevropská, protržní a konzervativní. V programových otázkách klade důraz na ekonomickou stabilitu, podporu podnikání a zajištění kvalitních veřejných služeb.
          </p>
          <a href="https://spolu25.cz/program"><h3 class="vol_prg">Volební program ⮕</h3></a>
        </div>
        <div class="party PIRATI">
          <h3>Piráti a Zelení</h3>
          <p>
            Piráti a Zelení spojili síly pro volby do Poslanecké sněmovny 2025. Toto spojenectví kombinuje progresivní přístupy Pirátů s environmentálními a sociálními hodnotami Zelených. Cílem je nabídnout voličům moderní, transparentní a ekologicky odpovědnou politiku.
          </p>
          <a href="https://nakopnemeto.pirati.cz/program/"><h3 class="vol_prg">Volební program ⮕</h3></a>
        </div>
        <div class="party SPD">
          <h3>SPD</h3>
          <p>
            SPD je politické hnutí založené Tomiem Okamurou. Profiluje se jako nacionalistické a protiimigrační, podporuje přímou demokracii prostřednictvím referend a kritizuje EU a NATO. Hnutí prosazuje restriktivní migrační politiku a ochranu tradičních hodnot.
          </p>
          <a href="https://spd.cz/"><h3 class="vol_prg">Volební program ⮕</h3></a>
        </div>
        <div class="party PRISAHA">
          <h3>PŘÍSAHA</h3>
          <p>
            Přísaha je politické hnutí založené v roce 2021 bývalým ředitelem Útvaru pro odhalování organizovaného zločinu (ÚOOZ) Robertem Šlachtou. Profiluje se jako proti-korupční a euroskeptické hnutí zaměřené na zefektivnění státní správy a ochranu práv občanů. 
          </p>
          <a href="https://www.prisaha.cz/volebni-program"><h3 class="vol_prg">Volební program ⮕</h3></a>
        </div>
    </div>

    </div>
    <div class="parties div2">
      <div class="grid-item">
      <div>
      <h1>Na volby s rozumem</h1>
      <p>Volby jsou příležitostí, jak ovlivnit směřování země. Rozhodování ale není jen o sympatiích k jednotlivým politikům – je dobré zohlednit více faktorů, abyste volili odpovědně a informovaně.</p>
      </div>
      <div>
      <h2>Zvažte své hodnoty a priority</h2>
      <p>Každý volič má jiné hodnoty – někomu jde o ekonomickou stabilitu, jinému o ekologii nebo svobodu jednotlivce. Zjistěte, které strany se nejvíce shodují s vašimi postoji.</p>
      </div>
      <div>
      <h2>Použijte nástroje, které vám pomohou</h2>
      <p>Pomoci může například politický kompas nebo volební průvodce, který analyzuje programy stran a ukáže vám, kde stojíte a které strany jsou vám nejblíže.</p>
      </div>
      </div>
      <div class="grid-item">
        <div>
        <h2>Sledujte programy stran</h2>
      <p>Podívejte se, co jednotlivé strany nabízejí konkrétně v otázkách, které vás zajímají – ekonomika, zdravotnictví, školství, životní prostředí, práva občanů. Nepodceňujte ani dlouhodobé plány a způsob, jakým chtějí své cíle realizovat.</p>
      </div>
      <div>
      <h2>Hledejte spolehlivé informace</h2>
      <p>Vybírejte ověřené zdroje, porovnávejte různé programy a vyhněte se neověřeným zprávám a populistickým slibům, které znějí dobře, ale nejsou realistické.</p>
      </div>
      
      </div>

    </div>
    
 

    </div>
    </AppLayout>
</template>
  

  