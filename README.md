# PHP Orientado a Objetos

Siga os arquivos **na ordem dos números**. Cada classe (`01-Livro.php`) vem seguida
do arquivo que a usa (`02-usando-o-Livro.php`). Leia a classe primeiro e depois
rode o arquivo "usando" no navegador.

## Como rodar

1. Abra o **XAMPP Control Panel** e clique em **Start** no Apache.
2. No navegador, acesse `http://localhost/pao-dos-pobres/`.
3. Entre na pasta da aula e clique no arquivo que você quer rodar.

## Trilha de estudos

### Aula 01: Classes e objetos (`aula01-classes-e-objetos/`)

| Arquivo | O que você aprende |
|---|---|
| `00-diagrama-classes-e-objetos.excalidraw` | O desenho da aula: classe = forma, objeto = bolo |
| `01-Livro.php` | Classe, propriedades, métodos, `public`, `$this`, construtor |
| `02-usando-o-Livro.php` | `new`, a setinha `->`, vários objetos da mesma classe |
| `03-Carro.php` | Exercício: uma classe sem construtor |
| `04-usando-o-Carro.php` | O problema do `public`: qualquer um muda qualquer coisa |

### Aula 02: Encapsulamento (`aula02-encapsulamento/`)

| Arquivo | O que você aprende |
|---|---|
| `00-diagrama-encapsulamento.excalidraw` | O desenho da aula: o cofre `private`, get e set |
| `00-por-que-classes.php` | O problema das variáveis soltas (escopo) |
| `01-ContaBancaria.php` / `02-...` | `private`, getter, por que não existe `setSaldo()` |
| `03-Pessoa.php` / `04-...` | Getter e setter (com validação) |
| `05-Usuario.php` / `06-...` | Quando **não** criar getter (a senha) |
| `07-Produto.php` / `08-...` | Método `private` como ajudante interno |

### Mapa geral: `00-arvore-de-heranca.excalidraw`

Na raiz do projeto fica a **árvore de herança completa** do RPG, com todas as classes
das aulas 03, 04 e 05 (uma cor por aula). Use para se localizar: quem é pai de quem,
quem assinou qual contrato e quem TEM uma arma.

### Aula 03: Herança (`aula03-heranca/`)

| Arquivo | O que você aprende |
|---|---|
| `00-personagens.excalidraw` | O desenho da aula: classe pai e classes filhas |
| `01-Personagem.php` | Classe pai, `protected`, o teste do "É UM" |
| `02-Guerreiro.php` | `extends`, `parent::__construct()`, sobrescrita de método |
| `03-Mago.php` | Parâmetro com valor padrão, `protected` pensando nos filhos |
| `04-Arqueiro.php` | `protected` x `private` dentro da herança |
| `05-MagoTrovao.php` | Herança em vários níveis (avô, pai e neto) |
| `06-Vilao.php` | Sobrescrever e ainda usar o pai: `parent::receberDano()` |
| `07-Arena.php` | **Rode este!** Array de objetos, `foreach` e a batalha |

### Aula 04: Interface (`aula04-interface/`)

| Arquivo | O que você aprende |
|---|---|
| `00-interface.excalidraw` | O desenho da aula: o contrato do controle e o PodeCurar |
| `01-Controle.php` | `interface`: o contrato, só a lista de métodos |
| `02-ControleXbox.php` | `implements`: a classe é obrigada a cumprir o contrato |
| `03-ControlePS.php` | Outra classe, o mesmo contrato, outro jeito de fazer |
| `04-usando-os-controles.php` | **Rode este!** Uma função que aceita qualquer `Controle` |
| `05-PodeCurar.php` | Interface no RPG, "É UM" x "PODE FAZER", `__DIR__` |
| `06-Curandeiro.php` | `extends` e `implements` juntos |
| `07-Paladino.php` | Famílias diferentes assinando o mesmo contrato |
| `08-Arena-da-Cura.php` | **Rode este!** Quem pode curar, cura |

### Aula 05: Classe abstrata e composição (`aula05-classe-abstrata-e-composicao/`)

| Arquivo | O que você aprende |
|---|---|
| `00-diagrama-abstrata-e-composicao.excalidraw` | O desenho da aula: a regra pronta, o golpe em aberto e a arma que encaixa |
| `01-Heroi.php` | `abstract class` e método abstrato: a regra pronta, o golpe em aberto |
| `02-Ladino.php` | Completando a classe abstrata, `#[Override]` |
| `03-Bardo.php` | Outro jeito de completar a mesma classe |
| `04-Arena-dos-Herois.php` | **Rode este!** O golpe especial e a regra de 1 por batalha |
| `05-Arma.php` | Composição: um objeto que vai morar dentro de outro |
| `06-Cavaleiro.php` | "É UM" x "TEM UM", a setinha dupla `$this->arma->getNome()` |
| `07-Arena-do-Ferreiro.php` | **Rode este!** Trocando a arma do cavaleiro |

> Em projetos de verdade, o arquivo tem só o nome da classe (`Livro.php`).
> Os números estão aqui apenas para mostrar a ordem de estudo.

## Preparando o ambiente

### 1. XAMPP

Instale o XAMPP com **PHP 8.2** (https://www.apachefriends.org). Ele já traz o PHP
dentro de `C:\xampp\php`.

### 2. Extensões do PHP

Extensões são "peças extras" que dão novos poderes ao PHP. Quase todas **já vêm
no XAMPP**, dentro de `C:\xampp\php\ext`: só precisamos **ligar**.

Para ligar, abra `C:\xampp\php\php.ini` no VS Code, procure a linha
e **apague o `;` do começo** (o `;` deixa a linha "desligada", como um comentário):

```ini
;extension=mbstring    <- desligada
extension=mbstring     <- ligada
```

Extensões que usamos neste curso:

| Linha no `php.ini` | Para que serve |
|---|---|
| `extension=mbstring` | Textos com acento. **Usada nas aulas** (`mb_strlen`) |
| `extension=exif` | Ler dados de fotos (precisa vir **depois** do mbstring) |
| `extension=mysqli` | Conectar no banco MySQL |
| `extension=pdo_mysql` | Conectar no MySQL usando PDO |
| `extension=pdo_sqlite` | Conectar no banco SQLite |
| `extension=curl` | Acessar outros sites e APIs |
| `extension=openssl` | Conexões seguras (https) |
| `extension=fileinfo` | Descobrir o tipo de um arquivo (imagem, PDF...) |
| `extension=gettext` | Traduções |
| `extension=bz2` | Arquivos compactados `.bz2` |
| `extension=ftp` | Enviar arquivos por FTP |

Depois de mexer no `php.ini`, **reinicie o Apache** no XAMPP (Stop e Start).

Para conferir quais estão ligadas, rode no terminal:

```
C:\xampp\php\php.exe -m
```

### 3. Xdebug (a única que NÃO vem no XAMPP)

O Xdebug é a extensão que deixa o VS Code "pausar" o PHP e mostrar o código
rodando linha por linha. Ela precisa ser **baixada**.

1. **Descubra a versão certa.** O jeito mais fácil é o assistente oficial:
   - Rode `C:\xampp\php\php.exe -i > info.txt` no terminal.
   - Abra https://xdebug.org/wizard, cole todo o conteúdo do `info.txt` e clique em **Analyse**.
   - O site diz qual arquivo baixar. Para o PHP 8.2 do XAMPP (64 bits) é o
     `php_xdebug-3.4.7-8.2-ts-vs16-x86_64.dll` ("TS" = Thread Safe, que é o caso do XAMPP).
2. **Renomeie** o arquivo baixado para `php_xdebug.dll` e coloque em `C:\xampp\php\ext`.
3. **Configure** colando isto no **final** do `php.ini`:

   ```ini
   [xdebug]
   zend_extension=xdebug
   xdebug.mode=debug
   xdebug.start_with_request=yes
   xdebug.client_port=9003
   ; (opcional) esconde o aviso "Could not connect" quando o VS Code não está depurando
   xdebug.log_level=0
   ```

   Repare: o Xdebug usa `zend_extension`, e não `extension`.
4. **Confira**: rode `C:\xampp\php\php.exe -v`. Deve aparecer a linha
   `with Xdebug v3.4.7`.
5. **Reinicie o Apache** no XAMPP.

> Se aparecer `Failed loading Zend extension 'xdebug'`, o arquivo não está em
> `C:\xampp\php\ext` com o nome `php_xdebug.dll`, ou a versão baixada não é a do seu PHP.

### 4. VS Code

1. Instale a extensão **PHP Debug** (autor: Xdebug) na aba de extensões (Ctrl+Shift+X).
2. Em **Arquivo > Preferências > Configurações**, abra o `settings.json` e acrescente:

   ```json
   "php.validate.executablePath": "C:\\xampp\\php\\php.exe",
   "php.debug.executablePath": "C:\\xampp\\php\\php.exe"
   ```

3. O arquivo `.vscode/launch.json` deste projeto já vem pronto.

## Depurando com Xdebug (ver o código rodando linha por linha)

1. No VS Code, clique na bolinha vermelha à esquerda do número de uma linha (**breakpoint**).
2. Abra a aba **Executar e Depurar** (Ctrl+Shift+D).
3. Escolha uma das opções:
   - **Launch currently open script**: roda o arquivo aberto, direto no VS Code.
   - **Listen for Xdebug**: depois abra o arquivo no navegador (com o Apache ligado).
4. O código para no breakpoint. Use **F10** para avançar linha por linha e
   veja os valores das variáveis e de `$this` no painel **Variáveis**.
