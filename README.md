# Lista 1 - Programação Back-end

## 📚 Sobre a atividade

Esta atividade foi desenvolvida na disciplina de **Programação Back-end**, do curso Técnico em Desenvolvimento de Sistemas da Escola SENAI "A. Jacob Lafer".

O objetivo da atividade é praticar conceitos básicos da linguagem **PHP**, utilizando variáveis, operadores, estruturas condicionais, estruturas de repetição, arrays e funções.

## 📝 Atividades

### 1. Cálculo de compra

Programa que recebe o **preço de um produto** e a **quantidade comprada**.

- Calcula o valor total da compra.
- Aplica **10% de desconto** quando o valor total é maior ou igual a R$ 200,00.
- Exibe o valor final da compra.

### 2. Aprovação do aluno

Programa que recebe a **média final** e a **quantidade de faltas** de um aluno.

O aluno é aprovado quando:

- A média é maior ou igual a 6,0;
- A quantidade de faltas é menor ou igual a 15.

Foi utilizado o operador lógico `&&` para verificar as duas condições.

### 3. Tabuada

Programa que utiliza a estrutura de repetição `for` para exibir a tabuada de **1 a 10** de um número informado.

O número utilizado fica armazenado em uma variável no início do código.

### 4. Notas dos alunos

Programa que armazena as notas de **5 alunos** em um `array`.

Foi utilizado o laço de repetição `foreach` para:

- Percorrer as notas;
- Calcular a média da turma;
- Identificar a maior nota;
- Identificar a menor nota.

### 5. Cálculo do IMC

Programa que possui a função:

```php
calcularIMC($peso, $altura)