# Equipe-Zafra-PI
Projeto Interdisciplinar do curso de Desenvolvimento de Software Multiplataforma - Fatec Jahu
<br/><br/>

<p>Grupo 7</p>
<p>Arthur Canzian</p>
<p>Leandro Prado de Mello Gusmão</p>
<br/><br/>

<p align="left" style="font-size:28px;"><strong><em>Documentação do PI</em></strong></p>
<details>
  <summary><strong>📑 Sumário</strong></summary>

- [1. Introdução](#1-introdução)
  - [Objetivos](#-objetivos)
  - [Metodologia](#-metodologia)
- [2. Requisitos](#2-requisitos)
  - [Requisitos funcionais](#-requisitos-funcionais)
  - [Requisitos não funcionais](#-requisitos-não-funcionais)
- [3. Modelo de casos de uso](#3-modelo-de-casos-de-uso)
- [4. Modelo do banco de dados](#4-modelo-do-banco-de-dados)
- [5. Banco de dados](#5-banco-de-dados)
- [6. Diagrama de classes](#6-diagrama-de-classes)
- [7. Estudo de viabilidade](#7-estudo-de-viabilidade)
- [8. Regras de negócio (Modelo canvas)](#8-regras-de-negócio-modelo-canvas)
- [9. Design](#9-design)
- [10. Protótipo](#10-protótipo)
- [11. Aplicação](#11-aplicação)

</details>

Para cada semestre, do 1º ao 6º, iremos utilizar este template para documentar o PI - incrementalmente.

# 1. Introdução
O Projeto descreve o desenvolvimento de um portal acadêmico para a Escola Zafra, fundada em 2025. O projeto visa disponibilizar ferramentas para a criação auxiliar a gestão da escola e a captação e alunos.
Como uma instituição de fundação recente, a Escola Zafra identifica a necessidade estratégica de implementar uma infraestrutura tecnológica própria, tornando essencial a transição para uma plataforma digital personalizada.
Com base nisso, o sistema busca:
- Facilitar o processo de inscrição e cadastro de alunos
- Oferecer ferramentas para a criação e gerenciamento de atividades acadêmicas, questionários e testes vocacionais
- ⁠Providenciar um canal de comunicação entre alunos e o corpo docente da escola

## • Objetivos
Criar uma plataforma website que seja gratuita e voltada à educação, captação e inclusão de pessoas, realocando-as para o mercado de trabalho.  Criação de um site básico, bem elaborado, responsivo e funcional para poder gerenciar todas as etapas da capacitação.

## • Metodologia
O desenvolvimento seguirá uma abordagem incremental, acompanhando os semestres do curso e as sprints do P.I. O protótipo inicial será um site responsivo, baseado nos conhecimentos adquiridos em sala de aula, contendo funcionalidades como login de aluno, funcionário e administrador, gestão de alunos e controle de materiais de sala de aula. 

Para o desenvolvimento do projeto serão utilizadas ferramentas como Figma para prototipação e design das interfaces, Visual Studio Code para programação e GitHub para versionamento do código. As principais tecnologias utilizadas serão HTML5, CSS3, Bootstrap e JavaScript para o desenvolvimento web. 

O projeto seguirá um modelo de desenvolvimento incremental, permitindo melhorias contínuas durante cada etapa do P.I.

# 2. Requisitos

Documento de requisitos de um sistema é um documento essencial que descreve os requisitos funcionais e não funcionais de um projeto de software. Serve como um modelo para o design, desenvolvimento e implementação do sistema, garantindo que todas as partes interessadas, desde analistas de negócios e desenvolvedores até usuários finais, tenham uma compreensão clara dos objetivos e escopo do sistema.

## • Requisitos funcionais
Atores do sistema: administrador (responsável pela gestão completa da plataforma), professor/voluntário (responsável por ministrar cursos e acompanhar os alunos), aluno (usuário que se inscreve e participa dos cursos), visitante (usuário não autenticado que acessa informação sobre o curso e realiza inscrições).

<strong>- Requisitos Funcionais para Administrador do Sistema</strong>

RF1 – Cadastrar cursos
<p>O sistema deve permitir que o diretor cadastre, edite e exclua cursos.</p>

RF2 – Cadastrar professores
<p>O sistema deve permitir que o diretor cadastre, edite e exclua professores.</p>

RF3 – Visualizar todos os alunos
<p>O sistema deve permitir que o diretor visualize todos os alunos cadastrados.</p>

RF4 – Acompanhar inscrições
<p>O sistema deve permitir que o diretor acompanhe as inscrições nos cursos.</p>

RF5 – Gerenciar links
<p>O sistema deve permitir que o diretor gerencie links de inscrição.</p>

<strong>- Requisitos Funcionais para Professor</strong>

RF6 – Visualizar cursos
<p>O sistema deve permitir que o professor visualize os cursos que ministra.</p>

RF7 – Visualizar alunos
<p>O sistema deve permitir que o professor visualize os alunos inscritos em seus cursos.</p>

RF8 – Registrar informações dos alunos
<p>O sistema deve permitir que o professor registre informações sobre os alunos (ex.: presença, notas, etc.).</p>

<strong>- Requisitos Funcionais para Aluno</strong>

RF9 – Cadastrar na plataforma
<p>O sistema deve permitir que o aluno se cadastre na plataforma.</p>

RF10 – Visualizar cursos disponíveis
<p>O sistema deve permitir que o aluno visualize cursos disponíveis.</p>

RF11 – Inscrever em cursos
<p>O sistema deve permitir que o aluno se inscreva em cursos.</p>

RF12 – Acessar área do aluno
<p>O sistema deve permitir que o aluno acesse sua área (plataforma do aluno).</p>

RF13 – Visualizar inscrições ativas
<p>O sistema deve permitir que o aluno visualize suas inscrições.</p>

<strong>- Requisitos Funcionais para Visitante</strong>

RF14 – Visualizar cursos disponíveis
<p>O sistema deve permitir que visitantes visualizem cursos disponíveis.</p>

RF15 – Inscrever em cursos
<p>O sistema deve disponibilizar um link de inscrição para os cursos.</p>

## • Requisitos não funcionais
Qualidade do sistema

<strong>- Requisitos de usabilidade</strong>

RNF1 – Interface intuitiva
<p>O sistema deve possuir interface simples e intuitiva.</p>

RNF2 – Responsividade
<p>O sistema deve ser responsivo (funcionar em celular, tablet, computador).</p>

<strong>- Requisitos de segurança</strong>

RNF3 – Autenticação
<p>O sistema deve exigir autenticação para acesso às áreas restritas.</p>

RNF4 – Dados seguros
<p>Os dados dos usuários devem ser armazenados de forma segura.</p>

<strong>- Requisitos de desempenho</strong>

RNF5 – Carregar páginas
<p>O sistema deve carregar páginas em até 3 segundos.</p>

RNF6 – Múltiplos usuários
<p>O sistema deve suportar múltiplos usuários simultâneos.</p>

<strong>- Requisito de disponibilidade</strong>

RNF7 – Disponível 24h
<p>O sistema deve estar disponível 24/7, salvo manutenções.</p>

<strong>- Requisito de manutenção</strong>

RNF8 – Desenvolvimento em módulos
<p>O sistema deve ser desenvolvido de forma modular para facilitar manutenção.</p>

# 3. Modelo de casos de uso
O diagrama de casos de uso, serve como representação visual para mostrar as principais funcionalidades de um sistema. Ele descreve as interações entre os atores (usuários) e o sistema por meio dos "casos de uso", que são as ações ou os serviços oferecidos. 

 
 <strong>CASOS DE USO RESUMIDOS </strong>

Caso de Uso: Acessar funcionalidades públicas <br/>
Atores envolvidos: Visitante. <br/>
Visão geral: O visitante acessa a Plataforma Zafra para visualizar informações sobre a escola, consultar os cursos disponíveis e realizar seu cadastro na plataforma. <br/>
 

Caso de Uso: Realizar login<br/> 
Atores envolvidos: Aluno, Professor e Administrador. <br/>
Visão geral: O usuário informa seu e-mail e senha cadastrados na plataforma para realizar o login e acessar as funcionalidades disponíveis de acordo com seu perfil de acesso. <br/>


Caso de Uso: Gerenciar atividades do aluno <br/>
Atores envolvidos: Aluno. <br/>
Visão geral: O aluno acessa sua área na plataforma para consultar informações dos cursos, realizar inscrições, acompanhar a situação de suas inscrições e visualizar os cursos nos quais está inscrito. <br/>


Caso de Uso: Gerenciar atividades do professor <br/>
Atores envolvidos: Professor. <br/>
Visão geral: O professor acessa sua área na plataforma para gerenciar suas turmas, visualizar os alunos inscritos nos cursos pelos quais é responsável e registrar a frequência dos alunos durante as aulas. <br/>


Caso de Uso: Gerenciar a plataforma <br/>
Atores envolvidos: Administrador. <br/>
Visão geral: O administrador acessa sua área administrativa para gerenciar os cursos, professores, alunos e inscrições, podendo cadastrar, consultar, editar e excluir informações conforme as permissões disponíveis para cada funcionalidade. <br/>


<strong>CASO DE USO DETALHADO </strong>

Caso de Uso: Realizar inscrição em curso <br/>
Ator: Aluno. <br/>

Pré-condições: <br/>
-O aluno deve possuir cadastro na Plataforma Zafra. <br/>
-O aluno deve estar autenticado na plataforma, utilizando seu e-mail e senha. <br/>
-O curso desejado deve estar disponível para inscrição. <br/>

Fluxo Principal (Sucesso): <br/>
-O aluno acessa a Plataforma Zafra e realiza o login utilizando seu e-mail e senha cadastrados. <br/>
-Após acessar sua conta, o aluno navega até a área de cursos disponíveis. <br/>
-O sistema apresenta os cursos oferecidos pela Escola Zafra, juntamente com suas respectivas informações. <br/>
-O aluno seleciona o curso no qual deseja realizar sua inscrição. <br/>
-O sistema apresenta os detalhes do curso selecionado para que o aluno possa consultar suas informações. <br/>
-O aluno seleciona a opção para realizar sua inscrição no curso. <br/>
-O sistema verifica a quantidade de vagas disponíveis no curso selecionado. <br/>
-Caso existam vagas disponíveis, o sistema registra a inscrição do aluno com o status de confirmada. <br/>
-O sistema apresenta uma mensagem informando que a inscrição foi realizada com sucesso e que a vaga está confirmada. <br/>

Fluxo Alternativo: <br/>
1. Curso sem vagas disponíveis: <br/>
1.1. Caso todas as vagas do curso estejam preenchidas, o sistema permite que o aluno entre na lista de espera. <br/>
1.2. O sistema registra a inscrição do aluno com o status de lista de espera. <br/>
1.3. O sistema apresenta uma mensagem informando que não existem vagas disponíveis no momento e que o aluno foi adicionado à lista de espera. <br/>

2. Curso indisponível: <br/>
2.1. Caso o curso não esteja disponível para inscrição, o sistema informa ao aluno que não é possível realizar a inscrição naquele momento. <br/>

3. Falha ao realizar a inscrição: <br/>
3.1. Caso ocorra algum problema durante o processamento da solicitação, o sistema informa ao aluno que não foi possível concluir a inscrição. <br/>

Pós-Condições: <br/>
-A inscrição do aluno fica registrada no banco de dados da Plataforma Zafra. <br/>
-O status da inscrição é definido como confirmada, caso existam vagas disponíveis, ou lista de espera, caso todas as vagas estejam preenchidas. <br/>
-O aluno pode consultar posteriormente a situação de sua inscrição por meio da plataforma.<br/>

# 4. Modelo do banco de dados
A modelagem do banco de dados da Plataforma Zafra foi realizada com base nos requisitos da aplicação, buscando organizar as informações e estabelecer os relacionamentos necessários entre as entidades do sistema. <br/>

Para a elaboração dos modelos iniciais, foram utilizadas as ferramentas brModelo e draw.io. Já o MySQL Workbench foi utilizado para a criação do diagrama Entidade-Relacionamento (DER), permitindo visualizar a estrutura das tabelas e seus respectivos relacionamentos.<br/>

# 5. Banco de dados
O MySQL foi escolhido como Sistema de Gerenciamento de Banco de Dados (SGBD) por ser amplamente utilizado no desenvolvimento de aplicações e oferecer recursos para o armazenamento, a consulta e o gerenciamento das informações.<br/>

O banco de dados foi criado e gerenciado utilizando o phpMyAdmin, disponibilizado pelo ambiente XAMPP, e o MySQL Workbench. Essas ferramentas facilitaram a execução de comandos SQL e as operações de inserção, alteração, consulta e exclusão de registros, sendo importantes durante o desenvolvimento e os testes da aplicação.<br/>

# 6. Diagrama de classes
O diagrama de classes é uma representação visual da estrutura de um sistema orientado a objetos.

# 7. Estudo de viabilidade
<strong>Viabilidade Operacional: </strong>

O projeto será desenvolvido em sprints conforme as entregas incrementais por semestre do P.I., com divisão de tarefas entre os cinco integrantes. A metodologia ágil garante essas entregas parciais e o controle de progresso contínuo. 

<strong>Viabilidade de Mercado: </strong>

O projeto possui viabilidade de mercado por ser uma plataforma desenvolvida especificamente para atender às necessidades da instituição cliente, oferecendo funcionalidades personalizadas para gerenciamento da escola. Diferente de plataformas genéricas, o sistema será adaptado conforme as demandas reais da instituição, tornando o gerenciamento mais organizado, acessível e eficiente. 

<strong>Viabilidade Técnica: </strong>

Nosso produto é viável tecnicamente pois a equipe possui conhecimento em HTML, CSS, JavaScript e frameworks modernos. Utilizando ferramentas gratuitas e acessíveis, como VSCode, Figma e GitHub, tornamos o desenvolvimento viável dentro do contexto acadêmico. 

<strong>Viabilidade Financeira: </strong>

O projeto é viável financeiramente falando pois o custo de desenvolvimento é zero e trata-se de ambiente acadêmico. A hospedagem inicial será feita em serviços gratuitos, com escalabilidade paga somente em caso de adoção real pela escola.

# 8. Regras de negócio (Modelo canvas)

O que foi elaborado? 

<strong>Proposta de valor: </strong>

Entregamos um sistema personalizado, único e atrativo, desenvolvido especialmente para atender às necessidades do cliente, facilitando a comunicação, o acesso às informações e o acompanhamento das atividades de forma prática, moderna e eficiente, centralizando a experiência educacional da escola em uma plataforma digital, acessível, intuitiva e organizada. 

Para quem foi elaborado? 

<strong>Segmento de clientes: </strong>

Jovens em busca do primeiro emprego e pessoas que desejam se qualificar ou se recolocar no mercado de trabalho, especialmente aquelas em situação de vulnerabilidade social ou com poucas condições financeiras para custear um novo curso. O projeto também é destinado a qualquer pessoa interessada em adquirir conhecimento profissionalizante e ampliar suas oportunidades de estudo e emprego. 

<strong>Canais: </strong>

Os canais para alcançar os clientes serão principalmente as redes sociais da escola Zafra e de todas as empresas parceiras, além da divulgação boca a boca, permitindo que as informações sobre os cursos e oportunidades alcancem cada vez mais pessoas da comunidade. 

<strong>Relacionamento com clientes: </strong>

Garantir suporte educacional e acesso simplificado aos cursos profissionalizantes, promovendo inclusão social, acompanhamento dos alunos e oportunidades de ingresso no mercado de trabalho. 

Como foi elaborado? 

<strong>Atividades principais: </strong>

Pesquisa e levantamento de requisitos, criação de protótipos das interfaces, desenvolvimento das páginas e funcionalidades do sistema, testes de usabilidade, correção de erros e documentação do projeto. 

<strong>Parcerias principais: </strong>

Fatec Jahu, Zafra, Raide Jahu, Grupo Jauense, Valseg, Elringklinger, Limer Stamp, Mais RH, Papelaria Jr, Santo Antonio. 

<strong>Recursos Principais: </strong>

Computadores e internet disponibilizados pela faculdade, notebooks e computadores pessoais da equipe de desenvolvimento, sistema web para testes e validação do sistema, ferramentas de desenvolvimento como VSCode e Figma, conhecimento da equipe de desenvolvimento em linguagens de programação. 

Quanto custará? 

<strong>Fontes de receita: </strong>

O projeto possui caráter acadêmico, não apresentando fontes de receita. Futuramente, poderão existir parcerias com empresas locais e instituições apoiadoras, assim como possíveis doações e parcerias educacionais. 

<strong>Estrutura de custos: </strong>

Hospedagem do sistema, internet e infraestrutura, manutenção e atualização da plataforma, recursos computacionais utilizados no desenvolvimento, horas de trabalho da equipe de desenvolvimento.

# 9. Design
Paleta de cor:
Azul escuro (#1E3983)
Azul marinho (#0F2563)
Ciano (#6DABBC)
Ciano Escuro (#60A1AF)
Azul bebê (#E7F0F9)
Cinza (#CFCFCF)
Branco (#FFFFFF)
Preto (#000000)

Tipografia:
Instrument Sans, Roboto

# 10. Protótipo
Link Protótipo - https://www.figma.com/design/LeJFP9L6ZnqMeJ6t9N9exC/Portal-do-aluno-zafra?node-id=0-1&t=No13j89CUywRDGzP-1

# 11. Aplicação
Link Aplicação - https://github.com/leandromello1/Equipe-Zafra-PI/tree/master
