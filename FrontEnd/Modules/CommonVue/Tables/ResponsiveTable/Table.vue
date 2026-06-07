<script lang="ts">
import { defineComponent, getCurrentInstance, onBeforeUnmount, onMounted, PropType, Ref, ref, toRef, watch } from 'vue'
import { IPagination } from '#CommonJs/Pagination/Contracts/IPagination'
import { Row } from '../TableClasses/Row'
import { createTableData, createTableRenderer } from './'
import { ITableColumnAttrMap } from './Types/ITableColumnAttrMap'

const _tableRenderer = createTableRenderer()
const _tableData = createTableData()

const refreshTable = (headers, columnsAttributesMap, models) =>
{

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

    _tableData.toggleSelectAllModels(false)

    _tableData.clearRows() //clear current rows

    for (const model of models) {
        _tableData.addRow(model)
    }

    _tableRenderer.setTableData(_tableData)
}

const events = ['display-rows', 'search', 'sort', 'pagination-changed', 'check-change', 'update:modelValue']

export default defineComponent({

    props: {
        tableTitle: {
            type: String,
            default: () => 'Records'
        },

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
            type: Object as PropType<ITableColumnAttrMap>,
        },

        emptyRecordsText: {
            type: String,
            default: () => 'No data'
        },

        paginated: {
            required: false,
            type: Boolean,
            default: false,
        },

        pagination: {
            required: false,
            type: Object as PropType<IPagination>,
            default: () => {
                return {
                    page: 1,
                    perPage: 5,
                    total: 0
                }
            }
        },

        canSelect: {
            required: false,
            type: Boolean,
            default: true
        },

        hasActions: {
            required: false,
            type: Boolean,
            default: true
        }
    },

    emits: events,

    setup (props, { slots, emit })
    {
        const headersRef = toRef(props, 'headers')
        const columnsAttributesMapRef = toRef(props, 'columnsAttributesMap')
        const modelsRef = toRef(props, 'models')

        refreshTable(headersRef.value, columnsAttributesMapRef.value, modelsRef.value)

        const instance = getCurrentInstance()

        watch(() => props.models, () => {
            refreshTable(props.headers, columnsAttributesMapRef.value, modelsRef.value)

            if (instance?.update) {
                instance.update()
            }

        }, { deep: true })


        const numOfHiddenColumns = ref(0) //number of hidden columns
        const responsiveTable = ref<HTMLElement | null>(null)
        const actionsCell = ref<HTMLElement | null>(null)
        const headCellsRefs: Array<Ref<HTMLElement | null>> = []

        headersRef.value?.forEach(() => {
            const headerCellRef = ref<HTMLElement | null>(null)
            headCellsRefs.push(headerCellRef)
        })


        const cellHidingWidths: number[] = [] // remember width of the table, when the hiding happened
        function tableResized () {
            const tableWidth = responsiveTable.value?.clientWidth || 0
            const actionCellRight = (actionsCell.value?.offsetLeft || 0) + (actionsCell.value?.offsetWidth || 0)

            if (actionCellRight > tableWidth) {
                numOfHiddenColumns.value ++
                cellHidingWidths[numOfHiddenColumns.value - 1] = responsiveTable.value?.clientWidth || 0 // table width at which hiding happened
            }
            else if (numOfHiddenColumns.value > 0 && cellHidingWidths[numOfHiddenColumns.value - 1] + 1 < tableWidth) {
                numOfHiddenColumns.value --
                cellHidingWidths.pop()
            }
        }

        const expandedRows = ref<number[]>([])
        function expandRowToggle (row: number)
        {
            const expandedRowIndex = expandedRows.value.indexOf(row)
            if (expandedRowIndex >= 0) { //remove from expanded
                expandedRows.value.splice(expandedRowIndex, 1)
            }
            else { // add to expanded
                expandedRows.value.push(row)
            }
        }

        function modelCheckToggle (row: Row, value: boolean)
        {
            _tableData.toggleSelectModel(row, value)

            emit('check-change', _tableData.getSelectedModelIds())

            if (instance?.update) {
                instance.update()
            }
        }

        function checkAllChange (value: boolean)
        {
            _tableData.toggleSelectAllModels(value)

            emit('check-change', _tableData.getSelectedModelIds())

            if (instance?.update) {
                instance.update()
            }
        }

        onMounted(() => {
            if (!responsiveTable.value) return
            window.addEventListener('resize', tableResized)
            tableResized ()
        })

        onBeforeUnmount(() => {
            if (!responsiveTable.value) return
            window.removeEventListener('resize', tableResized)
        })

        return () => _tableRenderer.render(
            slots, emit, props.tableTitle, responsiveTable, actionsCell, props.hasActions, headCellsRefs, numOfHiddenColumns,
            expandedRows, expandRowToggle, checkAllChange, modelCheckToggle, props.paginated, props.pagination, props.canSelect, props.emptyRecordsText)
    },
})
</script>


<style lang="scss" scoped>
@import 'datatables.net-bs5/css/dataTables.bootstrap5.css';
@import 'datatables.net-responsive-bs5/css/responsive.bootstrap5.css';

.dataTables_info {
    margin-top: 20px;
}

.theme-primary .paging_simple_numbers .pagination .paginate_button.active a {
    background-color: #3D80B2 !important;
}

.paging_simple_numbers .pagination .paginate_button {
    background-color: transparent !important;
}

.paging_simple_numbers .pagination .paginate_button a {
    padding: 8px 1px;
}

div.table-responsive>div.dataTables_wrapper>div.row {
    margin: 0;
}

.pagination {
    margin-top: 10px;
}

thead.table-light tr {
    background-color: #f1f5f7;
}

.pagination {
    .paginate_button {
        cursor: pointer;
    }
}

.sortable {
    cursor: pointer;
    width: 10px;

    &:before, &:after {
        position: absolute;
        bottom: 0.5em;
        display: block;
        opacity: .3;
    }


    &:before {
        left: -8px;
        content: "\f0360";
        font-family: "Material Design Icons";
        font-size: 1rem;
        top: 10px;

        position: absolute;
        bottom: 0.5em;
        display: block;
        opacity: .3;
    }

    &:after {
        left: -8px;
        content: "\f035d";
        font-family: "Material Design Icons";
        top: 17px;
        font-size: 1rem;
    }
}
</style>
