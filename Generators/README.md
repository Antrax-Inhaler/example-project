# LF2 Scaffolding Generators
The generators utilize `yeoman` scaffolding system to help create the files needed to communicate with LF2. To know more about `yeoman`, checkout the [documentation](https://yeoman.io/) on their site. The basic steps needed to run the generators are included here.

## Installation
First, install yeoman command line utility globally by running the following command:
```
npm install -g yo
```
After installing `yo`, navigate to the LF2 yeoman generator folder `generator-lf2`. Inside, run the following commands:
```
npm install

npm link
```
First command will install the dependencies such as yeoman-generator while the second will install the generators and symlink a global module to your local file.

## Running the Generators
Once the dependencies are installed and the generators are linked, the scaffolding can be ran by `yo name` where name is the name of the generator. In yeoman's structure, the generator's name is any text that comes after `generator-` of the main folder's name (i.e. `lf2`). To generate the necessary files for a new model, run the command:
```
yo lf2
```
This will create the files for ApiMaps, Exceptions list, ModelMaps, Models, Providers, Respositories, Service and connected Contracts. By default, this command will only install the backend files. To generate the frontend files, run:
```
yo lf2:fe
```
This will create the files for Brokers, components, IoC, Mappers, Menu, Models, Services, Views and connected Contracts. After generating backend files, make sure to add the necessary service providers inside `bootstrap/providers.php`. Everything should be ready after this.