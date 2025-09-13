<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
const props = defineProps({
  results: {
    type: Object,
    required: true,
    default: () => ({}) // Výchozí hodnota
  },
});

const partyColors = {
  "SPOLU": "rgba(255, 114, 6, 0.38)",
  "STAN": "rgba(215, 32, 121, 0.38)",
  "Stačilo!": "rgba(236, 109, 109, 0.38)",
  "Motoristé sobě": "rgba(101, 173, 241, 0.38)",
  "Piráti a Zelení": "rgba(231, 227, 118, 0.38)",
  "SPD": "rgba(98, 194, 231, 0.38)",
  "Přísaha": "rgba(150, 217, 243, 0.38)",
  "ANO 2011": "rgba(215, 233, 240, 0.45)"
};

const excludedParties = ["Authoritarian", "Libertarian", "Leftist", "Rightist"];
console.log(props.results);

const xPos = (props.results["Rightist"] - props.results["Leftist"] + 100) / 2;
const yPos = (props.results["Libertarian"] - props.results["Authoritarian"] + 100) / 2;
</script>    

<style scoped>
.opening {
  margin-top: 100px;
  text-align: center;
}
.grid-container {
  margin-top: 40px;
  display: grid;
  grid-template-columns: 50% 50%;
  gap: 16px;
  width: 80%;
  justify-items: center;

  padding-bottom: 50px;
  text-align: center;
}
.grid-item{
  display: flex;
  flex-direction: column; /* Obsah bude uspořádán vertikálně */
  align-items: center; /* Horizontální zarovnání na střed */
}


.party{
  margin-top: 40px;
padding: 10px 10px;
border-radius: 10px;
width: 200px;
box-shadow: 0 4px 10px 5px rgba(0, 0, 0, 0.1);
}
.party p
{
  text-align: left;
  width: 100%;
  font-family: Montserrat;
  font-weight: 600;
}


.canvas{
  position: relative;
    width: 220px;
    height: 220px;
    border-radius: 10px;
    background: #E3E9ED;
    margin-top: 40px;
    box-shadow: 0 4px 10px 5px rgba(0, 0, 0, 0.1);
}
.axis-x, .axis-y {
    position: absolute;
    background: #333;
    opacity: 0.5;
  }
  .axis-x {
    height: 2px;
    left: 28px; right: 28px;
    top: 50%;             /* vodorovná osa uprostřed */
  }
  .axis-y {
    width: 2px;
    top: 20px; bottom: 20px;
    left: 50%;            /* svislá osa uprostřed */
  }
  .label {
    position: absolute;
    font-size: 12px;
    color: #333;
  }
  .label.left   { left: 1px;  top: 50%; transform: translateY(-50%) rotate(-90deg); }
  .label.right  { right: 1px; top: 50%; transform: translateY(-50%) rotate(90deg); }
  .label.top    { top: 5px;   left: 50%; transform: translateX(-50%); }
  .label.bottom { bottom: 5px; left: 50%; transform: translateX(-50%); }

  .point {
    position: absolute;
    width: 14px; height: 14px;
    border-radius: 50%;
    background: red;
    transform: translate(-50%, -50%);
  }

  @media (max-width: 600px) {
    .grid-container {
      grid-template-columns: 100%;
      width: 100%;
    }
  }

</style>


<template>
    <AppLayout>
    <div class="min-h-screen flex flex-col justify-center items-center" >
      <div class="opening">
      <h1>Vaše výsledky</h1>
      <p class="text-lg">Volby 2025</p>
    </div>
      <div class="grid-container">
      <div class="grid-item">
          <h2>Shoda se stranami:</h2>
          <br>
          <p>Výsledky jsou pouze orientační. Názory stran vycházejí výhradně z jejich oficiálních volebních programů a prohlášení.</p>
            <template v-for="(result, index) in results" :key="index">
              <div
                v-if="!excludedParties.includes(index)"
                class="party"
                :style="{ backgroundColor: partyColors[index] }"
              >
                <p>{{ index }}:</p>
                <p>{{ result + '%' }}</p>
              </div>
            </template>
      </div>
      <div class="grid-item">
        <h2>Politický kompas:</h2>
        <br>
        <p>Vaše pozice vychází pouze z vašich odpovědí a interpretace dat, výsledky jsou orientační.</p>
        <div class="canvas">
          <div class="axis-x"></div>
          <div class="axis-y"></div>
          <div class="label left">Levice</div>
    <div class="label right">Pravice</div>
    <div class="label top">Autoritář</div>
    <div class="label bottom">Libertarián</div>
          <div class="point" :style="{ left: `${xPos}%`, top: `${yPos}%` }"></div>
        </div>
      </div>
      </div>
    </div>
    </AppLayout>
</template>
  

  