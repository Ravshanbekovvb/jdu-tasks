const deferFirstPrint = (graph, source) => {
	const stack = [source]
	const visited = {}
	visited[source] = true

	while (stack.length > 0) {
		const current = stack.pop()
		console.log(current)

		for (let neighbor of graph[current]) {
			if (!visited[neighbor]) {
				stack.push(neighbor)
				visited[neighbor] = true
			}
		}
	}
}

const graph = {
	a: ['c', 'b'],
	b: ['a', 'd'],
	c: ['a', 'd'],
	d: ['c', 'b', 'e'],
	e: ['d'],
}

deferFirstPrint(graph, 'a') // abdfce

console.log('------------------------------------>')

const breadthFirstPrint = (graph, source) => {
	const queue = [source]
	const visited = {}
	visited[source] = true

	while (queue.length > 0) {
		const current = queue.shift()
		console.log(current)

		for (let neighbor of graph[current]) {
			if (!visited[neighbor]) {
				queue.push(neighbor)
				visited[neighbor] = true
			}
		}
	}
}

const graphh = {
	a: ['b', 'c'],
	b: ['a', 'd'],
	c: ['a', 'd'],
	d: ['b', 'c', 'e'],
	e: ['d'],
}

breadthFirstPrint(graphh, 'a') //acbedf
