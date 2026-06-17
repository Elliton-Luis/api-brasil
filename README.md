# Horizo API - Agregador de Dados Econômicos

Um microserviço e API Gateway construído em Laravel para consolidar dados financeiros e macroeconômicos do Brasil e do mundo em um único endpoint padronizado.

## O Laboratório (Por que este projeto existe?)

Este projeto nasceu como um laboratório prático para explorar a fundo a Facade `Http::` do Laravel. O foco principal não foi apenas fazer a requisição, mas entender como lidar com a instabilidade de APIs de terceiros utilizando técnicas de resiliência e programação defensiva.

Foi uma oportunidade de colocar a mão na massa e testar recursos do framework em um cenário de integração real, construindo uma base sólida para futuras interfaces visuais.

## Funcionalidades

O agregador consulta múltiplas fontes (HG Brasil e Banco Central do Brasil) e retorna um payload JSON limpo contendo:
* Macroeconomia: Taxa Selic e IPCA atualizados.
* Criptomoedas: Cotação e variação do Bitcoin (BTC).
* Moedas (Forex): Cotação do Dólar (USD) e Euro (EUR).
* Bolsa de Valores: Pontuação e variação do Ibovespa.

## Tecnologias e Aprendizados

* PHP 8.x & Laravel: Stack principal da aplicação.
* Resiliência com HTTP Client: Aplicação de `timeout()` para evitar travamentos caso a API externa demore a responder, e `retry()` para tentar novamente em caso de falhas momentâneas da rede.
* Tratamento de Dados: Uso de `data_get()` e fallback values (`??`) para evitar que a aplicação quebre caso o JSON da API externa mude ou venha incompleto.
* Respostas Padronizadas: Retorno em `JsonResponse` com status codes adequados (ex: `503 Service Unavailable` em caso de falha nas fontes).

## Próximos Passos (Roadmap)

Como este é um projeto em evolução, os próximos passos planejados são:

- Otimização de Performance: Implementar `Http::pool` para realizar as requisições ao HGBrasil e BCB de forma concorrente (simultânea), reduzindo o tempo de resposta.
- Camada de Cache: Adicionar `Cache::remember()` para armazenar os dados temporariamente, evitando estourar o limite de requisições das APIs gratuitas.
- Front-end Reativo: Construir uma interface de usuário fluida (o ecossistema Vue.js é um forte candidato para consumir e exibir esses dados em tempo real).

## Como rodar localmente

1. Clone o repositório:
```bash
git clone https://github.com/Elliton-Luis/horizo-api.git
```
2. Instale as dependências:
```bash
composer install
```
3. Configure o arquivo .env:
```bash
cp .env.example .env
php artisan key:generate
```
4. Adicione sua chave da API HG Brasil no .env:
```bash
HG_BRASIL_KEY=sua_chave_aqui
```
5. Inicie o servidor:
```bash
php artisan serve
```
6. Acesse o endpoint (exemplo): http://localhost:8000/api/brazil
