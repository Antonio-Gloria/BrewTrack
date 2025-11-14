<table>
    <thead>
      <tr>
        <th scope="col">#</th>
        <th scope="col">Usuario</th>
        <th scope="col">Comentario</th>
        <th scope="col">Valoracion</th>
        <th scope="col">Fecha</th>
      </tr>
    </thead>
    <tbody>
        @foreach($reseñas as $key => $reseña)
            <tr>
                <td>{{$reseña->id}}</td>
                <td>{{$reseña->usuario_id}}</td>
                <td>{{$reseña->comentario}}</td>
                <td>{{$reseña->valoracion}}</td>
                <td>{{$reseña->fecha}}</td>
            </tr>
        @endforeach
    </tbody>
  </table>
 