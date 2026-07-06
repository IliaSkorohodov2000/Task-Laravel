<!DOCTYPE html>
<html lang="ru">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>Таблица логов</title>
		
		<style>
			.log-table td {
				min-width:50px;
				padding: 10px;
				text-align: center;
			}
			
			.table-responsive-wrapper {
				overflow-x: auto;
				width: 100%;
			}
		</style>
	</head>
	<body>
		<form action="{{ route('logs.index') }}" method="GET">
			<input type="text" name="search" placeholder="Поиск" value="{{ request('search') }}">
			
			<select name="type">
				<option value="">Все типы</option>
				@foreach($types as $type)
					<option value="{{ $type->value }}" {{ request('type') == $type->value ? 'selected' : '' }}>
						{{ $type->value }}
					</option>
				@endforeach
			</select>
			
			<select name="action">
				<option value="">Все действия</option>
				@foreach($actions as $action)
					<option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>
						{{ $action }}
					</option>
				@endforeach
			</select>
			
			<select name="service">
				<option value="">Все сервисы</option>
				@foreach($services as $service)
					<option value="{{ $service }}" {{ request('service') == $service ? 'selected' : '' }}>
						{{ $service }}
					</option>
				@endforeach
			</select>
			
			<select name="result">
				<option value="">Все результаты</option>
				@foreach($results as $result)
					<option value="{{ $result }}" {{ request('result') == $result ? 'selected' : '' }}>
						{{ $result }}
					</option>
				@endforeach
			</select>
			
			<select name="level">
				<option value="">Все уровни</option>
				@foreach($levels as $level)
					<option value="{{ $level }}" {{ request('level') == $level ? 'selected' : '' }}>
						{{ $level }}
					</option>
				@endforeach
			</select>
			
			<input type="date" name="date_from" value="{{ request('date_from') }}" placeholder="Дата с">
			<input type="date" name="date_to" value="{{ request('date_to') }}" placeholder="Дата по">
			
			<button type="submit">Применить</button>
			<a href="{{ route('logs.index') }}">Сброс</a>
		</form>
		<hr>

		<div class="table-responsive-wrapper">
			@if ($logs->count() > 0)
				<table class="log-table">
					<thead>
						<tr>
							<th>ID</th>
							<th>Created at</th>
							<th>Account ID</th>
							<th>Service ID</th>
							<th>Action</th>
							<th>Service</th>
							<th>Service name</th>
							<th>Host</th>
							<th>Message</th>
							<th>Result</th>
							<th>Level</th>
							<th>Type</th>
							<th>Logs</th>
							<th>Data</th>
							<th>User ID</th>
							<th>IP address</th>
							<th>Duration</th>
						</tr>
					</thead>
					<tbody>
						@foreach ($logs as $log)
							<tr>
								<td>{{ $log->id }}</td>
								<td>{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
								<td>{{ $log->account_id }}</td>
								<td>{{ $log->service_id }}</td>
								<td>{{ $log->action }}</td>
								<td>{{ $log->service }}</td>
								<td>{{ $log->service_name }}</td>
								<td>{{ $log->host }}</td>
								<td>{{ $log->message }}</td>
								<td>{{ $log->result }}</td>
								<td>{{ $log->level }}</td>
								<td>{{ $log->type }}</td>
								<td><pre>@json($log->logs)</pre></td>
								<td><pre>@json($log->data)</pre></td>
								<td>{{ $log->user_id }}</td>
								<td>{{ $log->ip_address }}</td>
								<td>{{ $log->duration }}</td>
							</tr>
						@endforeach
					</tbody>
				</table>
			@else
				<p>Ничего не найдено.</p>
			@endif
		</div>

		{{ $logs->links() }}
	</body>
</html>