<?php
class Pokemon
{
    public $nome;
    public $tipo;
    public $experiencia;
    public $hp;
    public $ataque;
    public $defesa;
    public $velocidade;
    public $sucessoChance;

    public function __construct(string $nome)
    {
        $this->nome = $nome;
        $this->experiencia = 1;
        $this->sucessoChance = 0.5;
    }

        function chance($Pokemon2, $Pokemon1){
            if ($this->hp + $this->ataque + $this->defesa + $this->velocidade >= 20) {
            $this->sucessoChance += 0.5;
        }
        if ($Pokemon2->hp + $this->ataque + $this->defesa + $this->velocidade >= 20) {
            $this->sucessoChance += 0.5;
        }
    }
    
    public function batalha($Pokemon2): string
    {
        $rolar = random_int(1, 100);
        $precisa = $this->sucessoChance * 100;
        if ($rolar <= $precisa) {
            $this->experiencia++;
            $this->sucessoChance = max(0.1, $this->sucessoChance - 0.1);
            $Pokemon2->sucessoChance = min(1.0, $Pokemon2->sucessoChance + 0.2);
            return "Sucesso! {$this->nome} agora é nível {$this->experiencia}. Nova chance: " . ($Pokemon2->sucessoChance * 100) . "%". "\nO inimigo {$Pokemon2->nome} continua nível {$Pokemon2->experiencia}. Chance aumentou para: " . ($Pokemon2->sucessoChance * 100) . "%";
        } else {
            $Pokemon2->experiencia++;
            $this->sucessoChance = min(1.0, $this->sucessoChance + 0.2);
            $Pokemon2->sucessoChance = max(0.1, $Pokemon2->sucessoChance - 0.1);
            return "Falha! {$this->nome} continua nível {$this->experiencia}. Chance aumentou para: " . ($this->sucessoChance * 100) . "%" . "\nO inimigo {$Pokemon2->nome} agora é nível {$Pokemon2->experiencia}. Chance diminuiu para: " . ($Pokemon2->sucessoChance * 100) . "%";
        }
    }


    public function PegarInfo($Pokemon2): string
    {
        return "{$this->nome} - Nível: {$this->experiencia} - Chance de Up: " . ($this->sucessoChance * 100) . "%" . "\n{$Pokemon2->nome} Nível: {$Pokemon2->experiencia} - Chance de Up: " . ($Pokemon2->sucessoChance * 100). "%" ;
    }
    function escolha($Pokemon, $Pokemon2)
    {
        do {
            $escolha = readline("1 para batalhar, 2 para pegar a informação e 3 para fechar: ");
            if ($escolha == 2) {
                echo $Pokemon->PegarInfo($Pokemon2) . "\n";
            }
            if ($escolha == 1) {
                echo $Pokemon->Batalha($Pokemon2) . "\n";
            }
        } while ($escolha != 3);
    }
}


$Pokemon1 = new Pokemon("pokemon 1");
$Pokemon1->sucessoChance  = 0.5;
$Pokemon1->experiencia = 1;
$Pokemon1->nome  = readline("Diga o nome do pokemon: ");
$Pokemon1->tipo = readline("Diga o tipo: ");
$Pokemon1->hp = readline("Diga o hp: ");
$Pokemon1->ataque = readline("Diga o ataque: ");
$Pokemon1->defesa = readline("Diga a defesa: ");
$Pokemon1->velocidade = readline("Diga a velocidade: ");

$Pokemon2 = new Pokemon("pokemon 2");
$Pokemon2->sucessoChance  = 0.5;
$Pokemon2->experiencia = 1;
$Pokemon2->nome  = readline("Diga o nome do pokemon: ");
$Pokemon2->tipo = readline("Diga o tipo: ");
$Pokemon2->hp = readline("Diga o hp: ");
$Pokemon2->ataque = readline("Diga o ataque: ");
$Pokemon2->defesa = readline("Diga a defesa: ");
$Pokemon2->velocidade = readline("Diga a velocidade: ");

$Pokemon1->escolha($Pokemon1, $Pokemon2);
