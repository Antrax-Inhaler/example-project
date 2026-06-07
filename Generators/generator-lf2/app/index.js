import Generator from 'yeoman-generator';

export default class extends Generator {
    async prompting() {
        this.answers = await this.prompt([
            {
                type: "input",
                name: "moduleName",
                message: "Module name (singular, e.g. User):",
            },
            {
                type: "input",
                name: "modelName",
                message: "Model name (singular, e.g. UserFinance):",
            },
            {
                type: "input",
                name: "tableName",
                message: "Table name:",
            },
            {
                type: "input",
                name: "exceptionAbbv",
                message: "Short exception code (e.g. usr for User):",
            },
            {
                type: "input",
                name: "shouldGenerateExpn",
                message: "Generate Exception csv file? [y/n]:",
            },
            {
                type: "input",
                name: "shouldGenerateServ",
                message: "Generate service file? [y/n]:",
            },
        ]);
    }

    writing() {
        // Create Contracts
        this._createContracts()

        // Create ApiMaps
        this._createApiMaps()

        // Create Exceptions
        if (this.answers.shouldGenerateExpn == 'y') {
            this._createExceptions()
        }

        // Create Model Maps
        this._createModelMaps()

        // Create Models and Factories
        this._createModelsAndFactories()

        // Create Repositories
        this._createRepositories()

        // Create Services
        if (this.answers.shouldGenerateServ == 'y') {
            this._createServices()
        }

        // Create Providers
        this._createProviders()
    }

    _createContracts() {
        // Model
        this.fs.copyTpl(
            this.templatePath('Contracts/Models/IModule.php'),
            this.destinationPath(`app/Modules/${this.answers.moduleName}s/Contracts/Models/I${this.answers.modelName}.php`),
            { moduleName: this.answers.moduleName, modelName: this.answers.modelName }
        );

        // Factory
        this.fs.copyTpl(
            this.templatePath('Contracts/Models/Factories/IModuleFactory.php'),
            this.destinationPath(`app/Modules/${this.answers.moduleName}s/Contracts/Models/Factories/I${this.answers.modelName}Factory.php`),
            { moduleName: this.answers.moduleName, modelName: this.answers.modelName }
        );

        // ModelMap
        this.fs.copyTpl(
            this.templatePath('Contracts/ModelMaps/IModuleMap.php'),
            this.destinationPath(`app/Modules/${this.answers.moduleName}s/Contracts/ModelMaps/I${this.answers.modelName}Map.php`),
            { moduleName: this.answers.moduleName, modelName: this.answers.modelName }
        );

        // Repository
        this.fs.copyTpl(
            this.templatePath('Contracts/Repositories/IModuleRepository.php'),
            this.destinationPath(`app/Modules/${this.answers.moduleName}s/Contracts/Repositories/I${this.answers.modelName}Repository.php`),
            { moduleName: this.answers.moduleName, modelName: this.answers.modelName }
        );
    }

    _createApiMaps() {
        this.fs.copyTpl(
            this.templatePath('ApiMaps/ModuleApiMap.php'),
            this.destinationPath(`app/Modules/${this.answers.moduleName}s/ApiMaps/${this.answers.modelName}ApiMap.php`),
            { moduleName: this.answers.moduleName, modelName: this.answers.modelName }
        );
    }

    _createExceptions() {
        this.fs.copyTpl(
            this.templatePath('Exceptions/Exceptions.csv'),
            this.destinationPath(`app/Modules/${this.answers.moduleName}s/Exceptions/Exceptions.csv`),
            { exceptionAbbv: this.answers.exceptionAbbv }
        );
    }

    _createModelMaps() {
        this.fs.copyTpl(
            this.templatePath('ModelMaps/ModuleMap.php'),
            this.destinationPath(`app/Modules/${this.answers.moduleName}s/ModelMaps/${this.answers.modelName}Map.php`),
            { moduleName: this.answers.moduleName, modelName: this.answers.modelName, tableName: this.answers.tableName }
        );
    }

    _createModelsAndFactories() {
        // Models
        this.fs.copyTpl(
            this.templatePath('Models/ModuleModel.php'),
            this.destinationPath(`app/Modules/${this.answers.moduleName}s/Models/${this.answers.modelName}.php`),
            { moduleName: this.answers.moduleName, modelName: this.answers.modelName }
        );

        // Factories
        this.fs.copyTpl(
            this.templatePath('Models/Factories/ModuleFactory.php'),
            this.destinationPath(`app/Modules/${this.answers.moduleName}s/Models/Factories/${this.answers.modelName}Factory.php`),
            { moduleName: this.answers.moduleName, modelName: this.answers.modelName }
        );
    }

    _createRepositories() {
        this.fs.copyTpl(
            this.templatePath('Repositories/ModuleRepository.php'),
            this.destinationPath(`app/Modules/${this.answers.moduleName}s/Repositories/${this.answers.modelName}Repository.php`),
            { moduleName: this.answers.moduleName, modelName: this.answers.modelName, modelNameLower: this.answers.modelName.toLowerCase() }
        );
    }

    _createServices() {
        this.fs.copyTpl(
            this.templatePath('Services/ModuleService.php'),
            this.destinationPath(`app/Modules/${this.answers.moduleName}s/Services/${this.answers.modelName}Service.php`),
            { moduleName: this.answers.moduleName, modelName: this.answers.modelName }
        );
    }

    _createProviders() {
        this.fs.copyTpl(
            this.templatePath('Providers/ModuleServiceProvider.php'),
            this.destinationPath(`app/Modules/${this.answers.moduleName}s/Providers/${this.answers.modelName}ServiceProvider.php`),
            { moduleName: this.answers.moduleName, modelName: this.answers.modelName, modelNameLower: this.answers.modelName.toLowerCase() }
        );
    }
};