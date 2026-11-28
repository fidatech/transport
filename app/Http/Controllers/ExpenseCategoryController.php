<?php

namespace App\Http\Controllers;

use App\Models\AccountCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Expense categories. The ten of Da Afghanistan Bank are fixed; a company may add its own,
 * and each of those is placed under one of the ten so the profit and loss statement stays in the DAB form.
 */
class ExpenseCategoryController extends CrudController
{
    protected string $model = AccountCategory::class;

    protected string $route = 'expense-categories';

    protected string $permission = 'accounts';

    protected string $title = 'Expense Categories';

    protected string $singular = 'Expense category';

    protected string $icon = 'receipt';

    protected array $search = ['name', 'name_local'];

    protected string $orderBy = 'sort';

    protected function query(Request $request): Builder
    {
        return AccountCategory::query()->where('nature', 'expense')->where('key', '!=', 'depreciation');
    }

    protected function fields(?Model $record): array
    {
        return [
            ['name' => 'name', 'label' => 'Name', 'rules' => ['required', 'string', 'max:150']],
            ['name' => 'name_local', 'label' => 'Name in Dari or Pashto', 'rules' => ['nullable', 'string', 'max:150']],
            ['name' => 'is_container_cost', 'label' => 'A cost of a container (customs, transport, agent allowance ...)', 'type' => 'checkbox', 'col' => 12,
                'help' => 'Container costs are chosen on the expenses of a container and counted in its profit and loss.'],
        ];
    }

    protected function columns(): array
    {
        return [
            'Name' => fn (AccountCategory $c) => $c->label(),
            'Used for' => fn (AccountCategory $c) => $c->is_container_cost ? __('Containers') : __('Office'),
            'Kind' => fn (AccountCategory $c) => $c->is_system ? __('Built in') : __('Added by the company'),
        ];
    }

    /** The built-in categories stay as they are. */
    protected function canEdit(Model $record): bool
    {
        return ! $record->is_system;
    }

    protected function beforeSave(array $data, ?Model $record, Request $request): array
    {
        if (! $record) {
            $data += ['key' => 'custom_'.Str::lower(Str::random(12)), 'nature' => 'expense', 'is_system' => false, 'sort' => 500];
        }

        return $data;
    }

    protected function deleteProblem(Model $record): ?string
    {
        return $record->accounts()->exists() ? __('This category already has accounts. It cannot be deleted.') : null;
    }
}
