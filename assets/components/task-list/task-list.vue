<script>
import DataTable from "@wexample/symfony-design-system/components/data-table/data-table.vue";

const DOMAIN = 'WexampleSymfonyTaskDsBundle.components.task-list.task-list::';

const STATUSES = { open: 'info', done: 'success' };

// The tasks of a subject, searched by title and narrowed by where they stand:
// opened on what is left to do, the others a filter away. It is handed its
// tasks (TaskListService::describe) and reads nothing itself — a page whose
// tasks change while it is open hands over the new ones, and what was typed,
// chosen or sorted stays.
export default {
  template: '#vue-template-wexample-symfony-task-ds-bundle-components-task-list-task-list',

  components: {
    DataTable
  },

  props: {
    app: {
      type: Object,
      required: true
    },
    tasks: {
      type: Array,
      default: () => []
    },
    // Where a task is read, from the task; null for a list leading nowhere.
    href: {
      type: Function,
      default: null
    },
    // What it opens in: a panel, so the list stays where it was.
    target: {
      type: String,
      default: 'panel'
    }
  },

  data() {
    return {
      filterValues: { state: ['open'] }
    };
  },

  computed: {
    rows() {
      return this.tasks.map((task) => ({
        ...task,
        // The filter reads the word, the capsule draws it.
        state: task.status,
        status: { type: STATUSES[task.status], label: this.word(`status.${task.status}`) }
      }));
    },

    columns() {
      return [
        { key: 'title', label: this.word('column.title'), sortable: true },
        { key: 'status', label: this.word('column.status'), cell: 'status', className: 'table--cell--fit' },
        // A signature may run on — « agent:main, for the agent of … » —: held to
        // a line, the title is what the list is read by.
        { key: 'author', label: this.word('column.author'), secondary: true, cell: 'clamp', lines: 1, width: 'm' },
        { key: 'date', label: this.word('column.date'), cell: 'date', dateFormat: 'date', sortable: true, className: 'table--cell--fit' }
      ];
    },

    rowLink() {
      return this.href ? { href: this.href, target: this.target } : null;
    },

    filters() {
      return [{
        key: 'state',
        label: this.word('column.status'),
        multiple: true,
        options: Object.keys(STATUSES).map((status) => ({
          value: status,
          label: this.word(`status.${status}`),
          count: this.tasks.filter((task) => task.status === status).length
        }))
      }];
    }
  },

  methods: {
    word(key) {
      return this.trans(DOMAIN + key);
    }
  }
};
</script>
