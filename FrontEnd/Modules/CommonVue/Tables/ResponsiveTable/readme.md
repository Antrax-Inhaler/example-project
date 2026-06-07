Example of using the table

        tableHeaders : [
            {
                name : 'id',
                title : 'id'
             },
            {
                name : 'firstName',
                title : 'First Name'
            },
            {
                name : 'username',
                title : 'Username'
            },
        ],

        userToTableMap : {
            'id' : null,
            'firstName' : null,
            'username' : null
        }


    <ywg-table
        :headers="tableHeaders"
        :models="users"
        :columns-attributes-map="userToTableMap"
    >
        <template v-slot:username = "model">
            <div class="username">
                 <click-edit
                    name="username"
                    :text="model.username"
                    @confirmed="(name, text) => {model.username = text}"
                 ></click-edit>
               </div>
        </template>
    </ywg-table>


This configuartion takes the users array and displays it in the table. For each column a slot can be used with any other componentns needed.
The corresponding model of that row is provided by binding. In this case  'v-slot:username = "model"'  means, that the user of the current row is
stored inside the model variable. On top of that, the column username will be rendered using the slot.