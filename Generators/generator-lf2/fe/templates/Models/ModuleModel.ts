import { Model } from '#CommonJs/Models/Model'
import { I<%= modelName %> } from '../Contracts/I<%= modelName %>'

export class <%= modelName %> extends Model implements I<%= modelName %>
{
    public sampleAttr: number | null = null
}