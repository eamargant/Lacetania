class Cotxe {
  static VELOCITAT_MAX = 250;
  static VELOCITAT_MIN = 0;

  constructor(marca, velocitat = 0) {
    this.marca = marca;
    this.velocitat = velocitat;
  }

  accelerar() {
    if (this.velocitat >= Cotxe.VELOCITAT_MAX) {
      console.log(`${this.marca} ja va a la velocitat màxima (${Cotxe.VELOCITAT_MAX} km/h)`);
      return;
    }
    this.velocitat = Math.min(this.velocitat + 10, Cotxe.VELOCITAT_MAX); //utilitzem Math.min per no superar el màxim, ja que retorna el valor més petit.
    console.log(`${this.marca} va a ${this.velocitat} km/h`);
  }

  fre() {
    if (this.velocitat <= Cotxe.VELOCITAT_MIN) {
      console.log(`${this.marca} ja està aturat (${Cotxe.VELOCITAT_MIN} km/h)`);
      return;
    }
    this.velocitat = Math.max(this.velocitat - 5, Cotxe.VELOCITAT_MIN); //Math.max retorna el valor més gran, així no baixem de 0.
    console.log(`${this.marca} va a ${this.velocitat} km/h`);
  }
}

//5 instàncies de Cotxe i les desem en un array
console.log('=== COTXES ===');

const cotxes = [
  new Cotxe('Seat', 50),
  new Cotxe('Renault', 90),
  new Cotxe('BMW', 120),
  new Cotxe('Audi', 250), //límit màxim
  new Cotxe('Toyota', 0), //límit mínim
];

cotxes.forEach((cotxe) => {
  cotxe.accelerar();
  cotxe.fre();
});
cotxes[4].fre(); //0km/h
cotxes[4].fre(); //prova limit

console.log(cotxes);

class Ev extends Cotxe {
  constructor(marca, velocitat = 0, carrega = 100) {
    super(marca, velocitat); //constuctor pare
    this.carrega = carrega;
  }

  chargeBattery(chargeTo) {
    if (chargeTo < 0 || chargeTo > 100) {
      console.log(`Càrrega no vàlida (${chargeTo}%). Ha de ser entre 0 i 100.`);
      return;
    }
    this.carrega = chargeTo;
    console.log(`${this.marca} carregat al ${this.carrega}%`);
  }

  //Sobrescribim el metode i en comptes de sumar 10km/h, suma +20 km/h i -1% de càrrega. Controla que hi hagi bateria.
  accelerar() {
    if (this.carrega <= 0) {
      console.log(`${this.marca} no té bateria! No pot accelerar. Cal carregar-lo.`);
      return;
    }
    if (this.velocitat >= Cotxe.VELOCITAT_MAX) {
      console.log(`${this.marca} ja va a la velocitat màxima (${Cotxe.VELOCITAT_MAX} km/h)`);
      return;
    }
    this.velocitat = Math.min(this.velocitat + 20, Cotxe.VELOCITAT_MAX);
    this.carrega--;
    console.log(`${this.marca} anirà a ${this.velocitat} km/h, amb una càrrega del ${this.carrega}%`);
  }
}

console.log('\n===HERÈNCIA ===');

const tesla = new Ev('Tesla', 120, 23);
tesla.accelerar();   
tesla.fre();      
tesla.chargeBattery(90); 
tesla.accelerar();      

console.log('\n===Un cocche sense bateria===');
const teslaSeco = new Ev('Tesla', 50, 1);
teslaSeco.accelerar();    
teslaSeco.accelerar();   
teslaSeco.chargeBattery(90);
teslaSeco.accelerar();  

