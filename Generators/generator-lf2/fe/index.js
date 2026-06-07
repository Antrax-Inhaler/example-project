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
                name: "shouldGenerateOptionals",
                message: "Generate broker, services, menu item, component and view files? [y/n]:",
            }
        ]);

        this.destinationFolder = `FrontEnd/Modules/${this.answers.moduleName}s/`
        this.modelNameParts = this.answers.modelName.split(/(?=[A-Z])/)
    }

    writing() {
        // Create Brokers
        if (this.answers.shouldGenerateOptionals == 'y') {
            this._createBrokers()
        }

        // Create components
        if (this.answers.shouldGenerateOptionals == 'y') {
            this._createComponents()
        }

        // Create Contracts
        this._createContracts()

        // Create ApiMappers
        this._createMappers()

        // Create Menu Items
        if (this.answers.shouldGenerateOptionals == 'y') {
            this._createMenuItems()
        }

        // Create Models and Factories
        this._createModelsAndFactories()

        // Create Service
        if (this.answers.shouldGenerateOptionals == 'y') {
            this._createServices()
        }

        // Create Views
        if (this.answers.shouldGenerateOptionals == 'y') {
            this._createViews()
        }

        // Create IoC files
        this._createIocFiles()
    }

    _createBrokers() {
        this.fs.copyTpl(
            this.templatePath('Brokers/ApiEndPoints.ts'),
            this.destinationPath(`${this.destinationFolder}Brokers/ApiEndPoints.ts`),
            { modelBrokerName: this.modelNameParts.join('_').toUpperCase(), modelRouteName: this.modelNameParts.join('-').toLowerCase() }
        );
    }

    _createComponents() {
        this.fs.copyTpl(
            this.templatePath('components/SampleComponent.vue'),
            this.destinationPath(`${this.destinationFolder}components/SampleComponent.vue`)
        );
    }

    _createContracts() {
        this.fs.copyTpl(
            this.templatePath('Contracts/IModuleModel.ts'),
            this.destinationPath(`${this.destinationFolder}Contracts/I${this.answers.modelName}.ts`),
            { moduleName: this.answers.moduleName, modelName: this.answers.modelName }
        );
    }

    _createMappers() {
        this.fs.copyTpl(
            this.templatePath('Mappers/ModuleApiMapper.ts'),
            this.destinationPath(`${this.destinationFolder}Mappers/${this.answers.modelName}ApiMapper.ts`),
            { moduleName: this.answers.moduleName, modelName: this.answers.modelName }
        );
    }

    _createMenuItems() {
        this.fs.copyTpl(
            this.templatePath('Menu/MenuItems.ts'),
            this.destinationPath(`${this.destinationFolder}Menu/MenuItems.ts`)
        );
    }

    _createModelsAndFactories() {
        // Models
        this.fs.copyTpl(
            this.templatePath('Models/ModuleModel.ts'),
            this.destinationPath(`${this.destinationFolder}Models/${this.answers.modelName}.ts`),
            { moduleName: this.answers.moduleName, modelName: this.answers.modelName }
        );

        // Factories
        this.fs.copyTpl(
            this.templatePath('Models/Factories/ModuleModelFactory.ts'),
            this.destinationPath(`${this.destinationFolder}Models/Factories/${this.answers.modelName}Factory.ts`),
            { moduleName: this.answers.moduleName, modelName: this.answers.modelName }
        );
    }

    _createServices() {
        this.fs.copyTpl(
            this.templatePath('Services/ModuleService.ts'),
            this.destinationPath(`${this.destinationFolder}Services/${this.answers.modelName}Service.ts`),
            { moduleName: this.answers.moduleName, modelName: this.answers.modelName, modelBrokerName: this.modelNameParts.join('_').toUpperCase() }
        );
    }

    _createViews() {
        this.fs.copyTpl(
            this.templatePath('Views/ModuleView.vue'),
            this.destinationPath(`${this.destinationFolder}Views/${this.answers.modelName}.vue`)
        );
    }

    _createIocFiles() {
        // Mappers
        this.fs.copyTpl(
            this.templatePath('IoC/Mappers/ModuleApiMapper.ts'),
            this.destinationPath(`FrontEnd/App/IoC/Mappers/${this.answers.modelName}ApiMapper.ts`),
            { moduleName: this.answers.moduleName, modelName: this.answers.modelName }
        );

        // Models
        this.fs.copyTpl(
            this.templatePath('IoC/Models/ModuleModel.ts'),
            this.destinationPath(`FrontEnd/App/IoC/Models/${this.answers.modelName}.ts`),
            { moduleName: this.answers.moduleName, modelName: this.answers.modelName }
        );

        // Factories
        this.fs.copyTpl(
            this.templatePath('IoC/Models/Factories/ModuleFactory.ts'),
            this.destinationPath(`FrontEnd/App/IoC/Models/Factories/${this.answers.modelName}Factory.ts`),
            { moduleName: this.answers.moduleName, modelName: this.answers.modelName }
        );

        // Services
        if (this.answers.shouldGenerateOptionals == 'y') {
            this.fs.copyTpl(
                this.templatePath('IoC/Services/ModuleService.ts'),
                this.destinationPath(`FrontEnd/App/IoC/Services/${this.answers.modelName}Service.ts`),
                { moduleName: this.answers.moduleName, modelName: this.answers.modelName }
            );
        }
    }
};