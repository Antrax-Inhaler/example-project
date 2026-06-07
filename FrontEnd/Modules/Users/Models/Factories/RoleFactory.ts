import { IAssocAny } from '#CommonJs/Types/Associative types'
import { modelFactory } from '#IoC/Models/Factories/ModelFactory'
import { Role } from '#IoC/Models/Role'
import { IRole } from '../../Contracts/Models/IRole'


export function createRole (attributes: IAssocAny = {}, ignoreEmpty = false): IRole
{
    return modelFactory<IRole>(Role)(attributes, ignoreEmpty)
}
