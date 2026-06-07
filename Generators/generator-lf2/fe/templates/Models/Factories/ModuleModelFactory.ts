import { modelFactory } from '#CommonJs/Models/ModelFactory'
import { IAssocAny } from '#CommonJs/Types/Associative types'
import { I<%= modelName %> } from '../../Contracts/I<%= modelName %>'
import { <%= modelName %> } from '../<%= modelName %>'

export function create<%= modelName %> (attributes: IAssocAny = {}, ignoreEmpty = false): I<%= modelName %>
{
    return modelFactory<I<%= modelName %>>(<%= modelName %>)(attributes, ignoreEmpty)
}