<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import Button from '@/Components/Button.vue';
const questions = [
  "Česká vláda by měla zpřísnit azylovou a návratovou politiku vůči nelegálním migrantům.",
  "Česká republika by měla podporovat Ukrajinu více než dosud (humanitárně, ekonomicky či vojensky).",
  "Volební právo občanů by mělo zahrnovat možnost celostátního referenda o zásadních otázkách jako členství v EU či přijetí eura.",
  "Daně by se měly snížit pro občany i pro podniky, i kdyby to znamenalo kratší dobu dosažení vyrovnaného rozpočtu.",
  "Stát by měl více zasahovat do cen energií, případně regulovat trh s nimi, aby byly pro občany dostupnější.",
  "Energetická soběstačnost a výroba elektřiny by měly mít prioritu, i když to znamená provést rozsáhlé investice do jaderných či jiných velkých technologických projektů.",
  "Česká vláda by měla zavést rovnou daňovou sazbu pro občany i firmy.",
  "Věk odchodu do důchodu by neměl být dále zvyšován.",
  "Stát by měl důrazněji bojovat proti korupci – tvrdší tresty a konfiskace majetku korupčních činitelů.",
  "Investice do infrastruktury (silnice, dálnice, železnice) by měly být prioritou před sociálními výdaji.",
  "ČR by měla přijmout euro v nejbližších letech, aby se prohloubila ekonomická integrace s EU.",
  "Vláda by měla více regulovat trh s bydlením (např. ceny nájmů, bytová výstavba, ochrana nájemníků).",
  "Zdravotnictví by mělo být plně financováno ze státního rozpočtu a zdravotní péče by měla být bezplatná pro všechny.",
  "Česká vláda by měla více podporovat umělou inteligenci a technologické inovace jako klíč k budoucí konkurenceschopnosti.",
  "Výdaje na obranu – ČR by měla zvyšovat své vojenské výdaje alespoň na 2 % HDP a posilovat armádu v rámci NATO.",
  "Minimální mzda by měla být každoročně automaticky zvyšována podle inflace.",
  "Český stát by měl posílit regulaci médií a sociálních sítí, aby bránil šíření dezinformací."
];

const answers = ref([]); 
const currentIndex = ref(0); //ref for tracking the current question index (auto updates the UI when changed)
const currentAnswer = ref(0);
const test = ref('test');
function nextQuestion(){
    answers.value[currentIndex.value] = currentAnswer.value;
    currentIndex.value++;
    currentAnswer.value = answers.value[currentIndex.value] ?? 0; //nastavi na 0 pokud neni odpoved
//  console.log(currentIndex.value);
}
function prevQuestion(){
    answers.value[currentIndex.value] = currentAnswer.value;
    if(currentIndex.value === 0) return; //nepusti index pod 0
    currentIndex.value--;
    currentAnswer.value = answers.value[currentIndex.value] ?? 0; //nastavi na
   // console.log(currentIndex.value);
}
function submitForm(){
    answers.value[currentIndex.value] = currentAnswer.value;
    console.log(answers.value);
    router.post('/form', { questions: answers.value })
}
</script>

<style scoped>

.container{
  margin-left: auto;
  margin-right: auto;
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 20px;
  gap: 20px;
  width: 100%;
  height: 110vh;
  justify-content: center;
}

.form{
  background: rgba(232, 232, 232, 0.80);
  box-shadow: 0 4px 10px 5px rgba(0, 0, 0, 0.25), 0 4px 4px 0 rgba(0, 0, 0, 0.25);
  border-radius: 20px;
  display: flex;
  flex-direction: column;
  gap: 12px;
  align-items: center;
  width: fit-content;
  height: fit-content;
  padding: 20px;
}

.buttons{
  display:flex;
  justify-content: space-between;
  width: 300px;
  margin-top: 20px;
}

.radio-btn{
  background: rgba(232, 232, 232, 0.80);
  box-shadow: 0 4px 10px 5px rgba(0, 0, 0, 0.25), 0 4px 4px 0 rgba(0, 0, 0, 0.25);
  padding: 10px 20px;
  border-radius: 10px;
  width: 230px;
  cursor: pointer;
  gap: 10px;
  display: flex;
  align-items: center;
}

.A{
  background: rgba(169, 247, 105, 0.50);
}
.B{
  background: rgba(169, 247, 105, 0.10);
}
.D{
  background: rgba(227, 29, 29, 0.10);
}
.E{
  background: rgba(227, 29, 29, 0.50);
}
.quest{
  max-width: 400px;
  text-align: center;
}


</style>



<template>
    <AppLayout>

    <div class="container">
      <div class="form">
        <p class="mb-2 font-semibold">Otázka {{ currentIndex + 1 }} / {{ questions.length }}</p>
      <div class=" quest mb-4 text-lg font-bold">
        {{ questions[currentIndex] }}
      </div>
    <label class="radio-btn A">
      <input type="radio" v-model="currentAnswer" :value="2" />
      Silně souhlasím 
    </label>
    <label class="radio-btn B">
      <input  type="radio" v-model="currentAnswer" :value="1" />
      Souhlasím 
    </label>
    <label class="radio-btn C">
      <input  type="radio" v-model.number="currentAnswer" :value="0" />
      Neutrální  
    </label>
    <label class="radio-btn D">
      <input  type="radio" v-model="currentAnswer" :value="-1" />
      Nesouhlasím 
    </label>
    <label class="radio-btn E">
      <input  type="radio" v-model="currentAnswer" :value="-2" />
      Silně nesouhlasím
    </label>
 

    <div class="buttons">
<!-- The Button component causes the nextQuestion or prevQuestion function to be called twice when clicked. The reason for this behavior is currently unknown. -->
  <button
    @click="prevQuestion"
    class="btn btn-secondary"
    type="button"
  >
    Zpět
  </button>

  <button
    v-if="currentIndex < questions.length - 1"
    @click="nextQuestion"
    class="btn btn-secondary"
    type="button"
  >
    Další
  </button>

  <button
    v-else
    @click="submitForm"
    class="btn btn-primary"
    type="button"
  >
    Odeslat
  </button>
</div>
    </div>
    </div>
    </AppLayout>
</template>
  

  
