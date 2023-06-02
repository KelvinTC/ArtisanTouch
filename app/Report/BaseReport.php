<?php


namespace App\Report;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\File;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Reader\Csv;
use PhpOffice\PhpSpreadsheet\Writer\Exception;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class BaseReport
{
    /**
     * @param $request
     * @param string $path
     * @throws Exception
     * @throws \PhpOffice\PhpSpreadsheet\Exception
     * @throws \PhpOffice\PhpSpreadsheet\Reader\Exception
     */
    public function completeReport($request, string $path): void
    {
        $excel = 'storage/reports/'. uniqid() . uniqid() . "-" . uniqid() . "-" . $request->id . '.xlsx';

        $reader = new Csv();
        $reader->setDelimiter(',');
        $reader->setSheetIndex(0);

        $spreadsheet = $reader->load(public_path($path));

        foreach (range('A', $spreadsheet->getActiveSheet()->getHighestDataColumn()) as $col) {
            $spreadsheet->getActiveSheet()
                ->getColumnDimension($col)
                ->setAutoSize(true);
        }

        // Remove quotes and make string

        foreach ($spreadsheet->getActiveSheet()->getRowIterator() as $row)
        {
            foreach ($row->getCellIterator() as $cell )
            {
                $cell->setValue(preg_replace("/(,|')/i" , '' , $cell->getValue()));
                $cell->setDataType(DataType::TYPE_STRING2);
            }
        }

        $writer = new Xlsx($spreadsheet);
        $writer->save(public_path($excel));

        $request->update([
            'end' => now(),
            'path' => $excel
        ]);

        try {

            File::delete(public_path($path));

        } catch (\Exception $exception){}

    }

    /**
     * @param $request
     * @return array
     */
    public function initReport($request): array
    {
        $path = 'storage/reports/' . uniqid() . "-" . uniqid() . "-" . $request->id . '.csv';
        $file = fopen(public_path($path), 'w+');
        return array($path, $file);
    }

    /**
     * @param $resource
     * @param $line
     * @return void
     */
    public function write($resource, $line)
    {
        $d = explode(",", $line);
        $out = "";
        foreach ($d as $key => $a) {
            if ($key + 1 == count($d)) {
                $out .= '' . $a;
                continue;
            }
            $out .= '' . $a . ',';
        }

        fwrite($resource, $out . PHP_EOL);
    }

    /**
     * @param $filter
     * @param Builder $model
     * @param array $overrides
     * @return Builder
     */
    protected function filterStatistics($filter, $model , $overrides = [])
    {
        return $model::filter($filter, $overrides , false);
    }

    /**
     * @param $array
     * @param $limit
     * @return array
     */
    private  function remove($array , $limit): array
    {
        $remove = true;
        $out = [];
        $original = $array;
        $copy = $array;

        foreach ($array as $key => $item)
        {
            if ($key == 0 || $key == count($original) - 1 || count($copy) <= $limit)
            {
                $out[] = $item;
                continue;
            }
            if ($remove)
            {
                unset($array[$key]);
                unset($copy[$key]);
                $remove = !$remove;
                continue;
            }
            $out[] = $remove;
            $remove = !$remove;
        }

        return array_values($array);
    }

    /**
     * @param $result
     * @param $column
     * @param $key
     * @param $limit
     * @return array
     */
    public function generateChartTableData($result ,  $column = 'name' , $key = 'month'  , $limit = 0 ): array
    {

        $result = array_map(function ($value) {
            return (array)$value;
        }, $result);

        $unique = collect($result)->unique($column)
            ->map(function ($value) use ($column) {
                return $value[$column];
            })->toArray();


        $data = collect($result)->groupBy(function ($value) use ($key) {
            return $value[$key];
        })->toArray();


        $labels = [];
        $datasets = [];
        $chartSets = [];

        foreach ($data as $key => $item )
        {
            $labels[] = $key;
            foreach ( $item as $c => $a )
            {
                foreach ($unique as $i )
                {
                    /** @noinspection UnSafeIsSetOverArrayInspection */
                    if (!isset($datasets[$i][$key]))
                    {
                        $datasets[$i][$key] = 0;
                    }
                }
                $datasets[$a[$column]][$key] = $a['count'];
            }
        }

        $datasets = array_map(function ($value) {
            return array_values($value);
        }, $datasets);

        $monthTotals = [];

        foreach ($datasets as $row)
        {
            foreach ($row as $key => $value)
            {
                if (isset($monthTotals[$key]))
                {
                    $monthTotals[$key] += (int)$value;
                } else {
                    $monthTotals[$key] = (int)$value;
                }
            }
        }

        $sideTotals = [];

        foreach ($datasets as $key => $row)
        {
            $sideTotals[$key] = array_sum($row);
            $chartSets[] = [
                'name' => $key,
                'data' => $row,
            ];
        }

        return [
            'chartDatasets' =>  $chartSets,
            'datasets' =>  $datasets,
            'keys' =>  $labels,
            'bottomTotals' => $monthTotals,
            'sideTotals' => $sideTotals,
        ];

    }

}
