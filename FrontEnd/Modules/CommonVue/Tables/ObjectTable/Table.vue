<script lang="ts">
import { IAssocString } from '#CommonJs/Types/Associative types'
import { defineComponent, getCurrentInstance, PropType, watch } from 'vue'
import { createTableData, createTableRenderer } from './index'

const _tableRenderer = createTableRenderer()
const _tableData = createTableData()

const refreshTable = (headers, columnsAttributesMap, models) =>
{ //todo add types

    _tableData.clearCols()

    for (const header of headers) {
        if (header.hasOwnProperty('tcIndex'))
            _tableData.addHeader(header, header.tcIndex) //use index if defined in the input
        else
            _tableData.addHeader(header) //push the new column to the right
    }

    _tableData.setColumnsToAttributesMap(columnsAttributesMap)

    if (!models) {
        _tableRenderer.setTableData(_tableData)

        return
    }

    _tableData.clearRows() //clear current rows

    for (const model of models) {
        _tableData.addRow(model)
    }

    _tableRenderer.setTableData(_tableData)
}


export default defineComponent({

    props: {
        headers: {
            type: Array,
            default: () => [],
        },

        models: { //array of models that will be displayed in the table
            type: Array,
            default: () => [],
        },

        columnsAttributesMap: { //maps column names to models attributes  'column': 'attribute', 'column': null can be used for short, if both names are equal
            required: true,
            type: Object as PropType<IAssocString>,
        },
    },

    setup (props, { slots })
    {
        refreshTable(props.headers, props.columnsAttributesMap, props.models)

        const instance = getCurrentInstance()

        watch(() => props.models, () => {
            refreshTable(props.headers, props.columnsAttributesMap, props.models)

            if (instance?.update) {
                instance.update()
            }

        }, { deep: true })

        return () => _tableRenderer.render(slots)
    },
})
</script>


<style lang="scss">
@import './table styles';
</style>
